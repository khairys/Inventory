-- =============================================================================
-- IMAP DEMO - MySQL Stored Procedures & Views
-- Mereplace semua SP SQL Server dari DB_SISAP2_MEI_LIVE
-- Jalankan di database: demo (atau sesuai DB_DATABASE di .env)
-- =============================================================================

-- =============================================================================
-- VIEWS
-- =============================================================================

DROP VIEW IF EXISTS V_HR_mOrganization;
CREATE VIEW V_HR_mOrganization AS
SELECT Id, Department, Initial, ParentId, Active
FROM HR_mOrganization;

DROP VIEW IF EXISTS V_HR_Driver;
CREATE VIEW V_HR_Driver AS
SELECT EmployeeNo as Id, FullName as DriverName, DeptId
FROM HR_Employee
WHERE IsDriver = 1 AND Active = 1;

DROP VIEW IF EXISTS V_FA_mPeriod;
CREATE VIEW V_FA_mPeriod AS
SELECT JournalPeriod, PeriodCode, Posted
FROM FA_mPeriod
ORDER BY PeriodCode DESC;

-- =============================================================================
-- DROP SPs agar bisa re-run script
-- =============================================================================
DROP PROCEDURE IF EXISTS SP_ZLoginAuthUserWeb;
DROP PROCEDURE IF EXISTS SP_ZUserAuth;
DROP PROCEDURE IF EXISTS SP_ZOpenDocSeries;
DROP PROCEDURE IF EXISTS SP_Gridutama_RMIN;
DROP PROCEDURE IF EXISTS SP_Gridutama_RMOUT;
DROP PROCEDURE IF EXISTS SP_Gridutama_INV_sSUM;
DROP PROCEDURE IF EXISTS SP_Gridutama_INV_MR_sSUMxx;
DROP PROCEDURE IF EXISTS SP_Gridutama_BP;
DROP PROCEDURE IF EXISTS SP_Cari_StockRM;
DROP PROCEDURE IF EXISTS SP_Cari_ItemPOPR;
DROP PROCEDURE IF EXISTS SP_ZDocNumbering;
DROP PROCEDURE IF EXISTS SP_ZDOC_SaveRegisterNumber;
DROP PROCEDURE IF EXISTS SP_AddEdit_INV_RMIN;
DROP PROCEDURE IF EXISTS SP_AddEdit_INV_RMOUT;
DROP PROCEDURE IF EXISTS SP_Save_INV_RMIN;
DROP PROCEDURE IF EXISTS SP_Save_INV_RMIN_Detail;
DROP PROCEDURE IF EXISTS SP_Save_INV_RMOUT;
DROP PROCEDURE IF EXISTS SP_Save_INV_RMOUT_Detail;
DROP PROCEDURE IF EXISTS SP_ZTRX_LogStatus;
DROP PROCEDURE IF EXISTS SP_Gridutama_INV_MR_KARTUSTOCK;
DROP PROCEDURE IF EXISTS SP_Gridutama_INV_MR_PRICE;

DELIMITER $$

-- =============================================================================
-- SP_ZLoginAuthUserWeb: Autentikasi user login
-- =============================================================================
CREATE PROCEDURE SP_ZLoginAuthUserWeb(
    IN p_username VARCHAR(50),
    IN p_password VARCHAR(100),
    IN p_loginType INT
)
BEGIN
    DECLARE v_userId INT DEFAULT NULL;
    DECLARE v_count INT DEFAULT 0;

    SELECT COUNT(*) INTO v_count
    FROM Z_Users
    WHERE UserLogon = p_username AND UserPassword = p_password AND Active = 1;

    IF v_count > 0 THEN
        SELECT
            u.UserId,
            u.UserLogon,
            u.NamaUser,
            u.DeptId,
            IFNULL(o.Department, 'Warehouse') AS DeptName,
            u.Location,
            u.Skin,
            u.WebDashboard,
            'OK' AS LogonStatus,
            'OK' AS PasswordStatus
        FROM Z_Users u
        LEFT JOIN HR_mOrganization o ON u.DeptId = o.Id
        WHERE u.UserLogon = p_username AND u.UserPassword = p_password AND u.Active = 1
        LIMIT 1;
    ELSE
        SELECT
            NULL AS UserId,
            p_username AS UserLogon,
            NULL AS NamaUser,
            NULL AS DeptId,
            NULL AS DeptName,
            NULL AS Location,
            NULL AS Skin,
            NULL AS WebDashboard,
            'NG' AS LogonStatus,
            'NG' AS PasswordStatus;
    END IF;
END$$

-- =============================================================================
-- SP_ZUserAuth: Ambil daftar modul yang bisa diakses user
-- =============================================================================
CREATE PROCEDURE SP_ZUserAuth(IN p_userId INT)
BEGIN
    SELECT
        m.Id,
        m.ParentId,
        IFNULL(m.ModIcon, '') AS ModIcon,
        IFNULL(m.ModInitial, '') AS ModInitial,
        m.ModTitle,
        IFNULL(m.ObjectExection, '') AS ObjectExection,
        IFNULL(m.WebExecution, '') AS WebExecution,
        m.ModSequence,
        p_userId AS UserId
    FROM Z_Modules m
    INNER JOIN Z_UserModules um ON m.Id = um.ModuleId
    WHERE um.UserId = p_userId
    ORDER BY m.ModSequence, m.Id;
END$$

-- =============================================================================
-- SP_ZOpenDocSeries: Ambil document series yang bisa digunakan user
-- =============================================================================
CREATE PROCEDURE SP_ZOpenDocSeries(IN p_userId INT, IN p_moduleId INT)
BEGIN
    SELECT
        ds.DocSeries,
        ds.DocDesc,
        ds.Prefix
    FROM Z_DocSeries ds
    INNER JOIN Z_UserDocSeries uds ON ds.DocSeries = uds.DocSeries
    WHERE uds.UserId = p_userId
      AND ds.ModuleId = p_moduleId
      AND ds.Active = 1
    ORDER BY ds.DocSeries;
END$$

-- =============================================================================
-- SP_Gridutama_RMIN: Grid data Material Received
-- =============================================================================
CREATE PROCEDURE SP_Gridutama_RMIN(
    IN p_nGrid      INT,
    IN p_nModuleId  INT,
    IN p_cLocation  VARCHAR(10),
    IN p_nPeriode   INT,
    IN p_nDeptId    INT,
    IN p_nDateFrom  VARCHAR(20),
    IN p_nDateTo    VARCHAR(20)
)
BEGIN
    DECLARE v_dateFrom DATE;
    DECLARE v_dateTo   DATE;

    -- Tentukan range tanggal
    IF p_nPeriode > 0 THEN
        SET v_dateFrom = STR_TO_DATE(CONCAT(LEFT(p_nPeriode,4), '-', RIGHT(p_nPeriode,2), '-01'), '%Y-%m-%d');
        SET v_dateTo   = LAST_DAY(v_dateFrom);
    ELSE
        SET v_dateFrom = STR_TO_DATE(p_nDateFrom, '%Y-%m-%d');
        SET v_dateTo   = STR_TO_DATE(p_nDateTo,   '%Y-%m-%d');
    END IF;

    -- Return received documents
    SELECT
        r.TRX_UID,
        r.TRX_Date,
        r.DocNo,
        IFNULL(r.DocSeriesName, 'Bukti Penerimaan Barang') AS DocSeriesName,
        IFNULL(r.RefNumber, '')   AS RefNumber,
        IFNULL(r.DeptIdFrom, 0)  AS DeptIdFrom,
        IFNULL(r.DeptIdTo, 0)    AS DeptIdTo,
        IFNULL(r.Remarks, '')    AS Remarks,
        IFNULL(r.Operator, '')   AS Operator,
        r.CreatedDate,
        r.PaymentDue,
        IFNULL(r.BPName, '')     AS BPName,
        r.LastDocStatus,
        CASE r.LastDocStatus
            WHEN 1 THEN 'Open Data'
            WHEN 2 THEN 'Printed'
            WHEN 3 THEN 'Dept Verified'
            ELSE 'Unknown'
        END                      AS DataStatus,
        r.ModuleId
    FROM INV_MR_Receive r
    WHERE r.Location = p_cLocation
      AND r.TRX_Date BETWEEN v_dateFrom AND v_dateTo
      AND (p_nDeptId = 0 OR r.DeptIdTo = p_nDeptId OR r.DeptIdFrom = p_nDeptId)
    ORDER BY r.TRX_Date DESC, r.DocNo DESC;
END$$

-- =============================================================================
-- SP_Gridutama_RMOUT: Grid data Material Issued
-- nGrid=1 → header list, nGrid=0 → detail list with item lines
-- =============================================================================
CREATE PROCEDURE SP_Gridutama_RMOUT(
    IN p_nGrid     INT,
    IN p_nModuleId INT,
    IN p_cLocation VARCHAR(10),
    IN p_nDateFrom VARCHAR(20),
    IN p_nDateTo   VARCHAR(20),
    IN p_nX        INT,
    IN p_nDeptId   INT
)
BEGIN
    DECLARE v_dateFrom DATE;
    DECLARE v_dateTo   DATE;

    SET v_dateFrom = STR_TO_DATE(p_nDateFrom, '%Y-%m-%d');
    SET v_dateTo   = STR_TO_DATE(p_nDateTo,   '%Y-%m-%d');

    IF p_nGrid = 1 THEN
        -- Header/summary view
        SELECT
            h.TRX_UID,
            h.TRX_Date,
            h.DocNo,
            IFNULL(h.DocSeriesName, 'Bon Keluar') AS DocSeriesName,
            IFNULL(h.ReffNo, '')        AS ReffNo,
            IFNULL(f.Department, '')    AS DeptFrom,
            IFNULL(t.Department, '')    AS DeptTo,
            IFNULL(h.VehicleNo, '')     AS VehicleNo,
            IFNULL(h.DriverName, '')    AS DriverName,
            IFNULL(h.ShipTo, '')        AS ShipTo,
            h.Location,
            IFNULL(h.Remarks, '')       AS Remarks,
            CASE h.LastDocStatus
                WHEN 1 THEN 'Open Data'
                WHEN 2 THEN 'Printed'
                WHEN 3 THEN 'Dept Verified'
                ELSE 'Unknown'
            END                         AS DataStatus,
            h.LastDocStatus,
            h.Editable,
            h.DeptIdFrom,
            h.DeptIdTo,
            h.ModuleId
        FROM INV_MR_Issued h
        LEFT JOIN HR_mOrganization f ON h.DeptIdFrom = f.Id
        LEFT JOIN HR_mOrganization t ON h.DeptIdTo   = t.Id
        WHERE h.Location = p_cLocation
          AND h.TRX_Date BETWEEN v_dateFrom AND v_dateTo
          AND (p_nDeptId = 0 OR h.DeptIdFrom = p_nDeptId OR h.DeptIdTo = p_nDeptId)
        ORDER BY h.TRX_Date DESC, h.DocNo DESC;

    ELSE
        -- Detail/line view (each item line)
        SELECT
            h.TRX_UID,
            h.TRX_Date,
            h.DocNo,
            IFNULL(h.ReffNo, '')        AS ReffNo,
            d.ItemCode,
            IFNULL(m.ItemName, d.ItemCode) AS ItemName,
            IFNULL(sp.SpecDescription, '') AS Brand,
            d.QtyOut,
            IFNULL(u.Uom, 'PCS')        AS UnitContent,
            IFNULL(d.LineRemark, '')    AS LineRemark,
            ''                          AS JobOrder,
            h.DeptIdFrom,
            h.DeptIdTo,
            h.LastDocStatus,
            h.Editable
        FROM INV_MR_Issued h
        LEFT JOIN INV_MR_IssuedDetail  d  ON h.TRX_UID  = d.TRX_UID
        LEFT JOIN FA_ItemMasterData     m  ON d.ItemCode = m.ItemCode
        LEFT JOIN FA_mSpec07            sp ON m.Spec07   = sp.Id
        LEFT JOIN INV_mUOM              u  ON d.UomOut   = u.Id
        WHERE h.Location = p_cLocation
          AND h.TRX_Date BETWEEN v_dateFrom AND v_dateTo
          AND (p_nDeptId = 0 OR h.DeptIdFrom = p_nDeptId OR h.DeptIdTo = p_nDeptId)
        ORDER BY h.TRX_Date DESC, h.DocNo DESC;
    END IF;
END$$

-- =============================================================================
-- SP_Gridutama_INV_sSUM: Ringkasan stok untuk dashboard
-- =============================================================================
CREATE PROCEDURE SP_Gridutama_INV_sSUM(
    IN p_nGrid    INT,
    IN p_nPeriode INT,
    IN p_nDeptId  INT
)
BEGIN
    DECLARE v_dateFrom DATE;
    DECLARE v_dateTo   DATE;

    IF p_nPeriode > 0 THEN
        SET v_dateFrom = STR_TO_DATE(CONCAT(LEFT(p_nPeriode,4), '-', RIGHT(p_nPeriode,2), '-01'), '%Y-%m-%d');
        SET v_dateTo   = LAST_DAY(v_dateFrom);
    ELSE
        SET v_dateFrom = DATE_FORMAT(NOW(), '%Y-%m-01');
        SET v_dateTo   = LAST_DAY(NOW());
    END IF;

    SELECT
        i.ItemCode,
        IFNULL(
            (SELECT SUM(d.QtyTotal) FROM INV_MR_ReceiveDetail d
             INNER JOIN INV_MR_Receive h ON d.TRX_UID = h.TRX_UID
             WHERE d.ItemCode = i.ItemCode
               AND h.TRX_Date <= v_dateTo)
            -
            IFNULL((SELECT SUM(d.QtyOut) FROM INV_MR_IssuedDetail d
             INNER JOIN INV_MR_Issued h ON d.TRX_UID = h.TRX_UID
             WHERE d.ItemCode = i.ItemCode
               AND h.TRX_Date <= v_dateTo), 0)
        , 0) AS OnhandStock,
        IFNULL(m.BaseUom, 1) AS UomId,
        IFNULL(u.Uom, 'PCS') AS UomName
    FROM FA_ItemMasterData i
    LEFT JOIN INV_mUOM m_uom ON i.BaseUom = m_uom.Id
    LEFT JOIN INV_mUOM u     ON i.BaseUom = u.Id
    LEFT JOIN FA_mSpec07 sp  ON i.Spec07  = sp.Id
    WHERE i.InventoryItem = 1 AND i.Active = 1
    ORDER BY i.ItemCode;
END$$

-- =============================================================================
-- SP_Gridutama_INV_MR_sSUMxx: Detail stok per material dengan mutasi
-- =============================================================================
CREATE PROCEDURE SP_Gridutama_INV_MR_sSUMxx(
    IN p_nGrid    INT,
    IN p_cLoc     VARCHAR(10),
    IN p_dateFrom VARCHAR(20),
    IN p_dateTo   VARCHAR(20),
    IN p_nDeptId  INT,
    IN p_nX       INT,
    IN p_nY       INT
)
BEGIN
    DECLARE v_dateFrom DATE;
    DECLARE v_dateTo   DATE;
    DECLARE v_prevDate DATE;

    SET v_dateFrom = STR_TO_DATE(p_dateFrom, '%Y-%m-%d');
    SET v_dateTo   = STR_TO_DATE(p_dateTo,   '%Y-%m-%d');
    SET v_prevDate = DATE_SUB(v_dateFrom, INTERVAL 1 DAY);

    SELECT
        i.ItemCode,
        i.ItemName,
        IFNULL(sp.SpecDescription, '-')  AS Brand,
        CASE i.ItemGroup
            WHEN 3 THEN 'Electrical'
            WHEN 4 THEN 'Mechanical'
            WHEN 5 THEN 'Chemical'
            WHEN 6 THEN 'Safety'
            WHEN 8 THEN 'Office'
            ELSE 'General'
        END AS SubCategory,
        IFNULL(u.Uom, 'PCS')             AS UnitContent,
        -- Begin Stock (before dateFrom)
        IFNULL((
            SELECT SUM(d.QtyTotal) FROM INV_MR_ReceiveDetail d
            INNER JOIN INV_MR_Receive h ON d.TRX_UID = h.TRX_UID
            WHERE d.ItemCode = i.ItemCode AND h.TRX_Date <= v_prevDate
        ), 0) -
        IFNULL((
            SELECT SUM(d.QtyOut) FROM INV_MR_IssuedDetail d
            INNER JOIN INV_MR_Issued h ON d.TRX_UID = h.TRX_UID
            WHERE d.ItemCode = i.ItemCode AND h.TRX_Date <= v_prevDate
        ), 0)                            AS BeginContent,
        -- Received in period
        IFNULL((
            SELECT SUM(d.QtyTotal) FROM INV_MR_ReceiveDetail d
            INNER JOIN INV_MR_Receive h ON d.TRX_UID = h.TRX_UID
            WHERE d.ItemCode = i.ItemCode
              AND h.TRX_Date BETWEEN v_dateFrom AND v_dateTo
        ), 0)                            AS ReceivedContent,
        -- Issued in period
        IFNULL((
            SELECT SUM(d.QtyOut) FROM INV_MR_IssuedDetail d
            INNER JOIN INV_MR_Issued h ON d.TRX_UID = h.TRX_UID
            WHERE d.ItemCode = i.ItemCode
              AND h.TRX_Date BETWEEN v_dateFrom AND v_dateTo
        ), 0)                            AS IssuedContent,
        -- End Stock
        (
            IFNULL((SELECT SUM(d.QtyTotal) FROM INV_MR_ReceiveDetail d
            INNER JOIN INV_MR_Receive h ON d.TRX_UID = h.TRX_UID
            WHERE d.ItemCode = i.ItemCode AND h.TRX_Date <= v_dateTo), 0) -
            IFNULL((SELECT SUM(d.QtyOut) FROM INV_MR_IssuedDetail d
            INNER JOIN INV_MR_Issued h ON d.TRX_UID = h.TRX_UID
            WHERE d.ItemCode = i.ItemCode AND h.TRX_Date <= v_dateTo), 0)
        )                                AS EndStockContent,
        -- Pack equivalents (simplified — same as content for demo)
        IFNULL((
            SELECT SUM(d.QtyPack) FROM INV_MR_ReceiveDetail d
            INNER JOIN INV_MR_Receive h ON d.TRX_UID = h.TRX_UID
            WHERE d.ItemCode = i.ItemCode AND h.TRX_Date <= v_prevDate
        ), 0)                            AS BeginPack,
        IFNULL((
            SELECT SUM(d.QtyPack) FROM INV_MR_ReceiveDetail d
            INNER JOIN INV_MR_Receive h ON d.TRX_UID = h.TRX_UID
            WHERE d.ItemCode = i.ItemCode
              AND h.TRX_Date BETWEEN v_dateFrom AND v_dateTo
        ), 0)                            AS ReceivedPack,
        IFNULL((
            SELECT SUM(d.QtyPack) FROM INV_MR_IssuedDetail d
            INNER JOIN INV_MR_Issued h ON d.TRX_UID = h.TRX_UID
            WHERE d.ItemCode = i.ItemCode
              AND h.TRX_Date BETWEEN v_dateFrom AND v_dateTo
        ), 0)                            AS IssuedPack,
        (
            IFNULL((SELECT SUM(d.QtyPack) FROM INV_MR_ReceiveDetail d
            INNER JOIN INV_MR_Receive h ON d.TRX_UID = h.TRX_UID
            WHERE d.ItemCode = i.ItemCode AND h.TRX_Date <= v_dateTo), 0) -
            IFNULL((SELECT SUM(d.QtyPack) FROM INV_MR_IssuedDetail d
            INNER JOIN INV_MR_Issued h ON d.TRX_UID = h.TRX_UID
            WHERE d.ItemCode = i.ItemCode AND h.TRX_Date <= v_dateTo), 0)
        )                                AS EndStockPack
    FROM FA_ItemMasterData i
    LEFT JOIN FA_mSpec07 sp ON i.Spec07  = sp.Id
    LEFT JOIN INV_mUOM   u  ON i.BaseUom = u.Id
    WHERE i.InventoryItem = 1 AND i.Active = 1
      AND i.ItemGroup IN (3,4,5,6,8)
    HAVING (ReceivedContent > 0 OR IssuedContent > 0 OR EndStockContent > 0 OR BeginContent > 0)
    ORDER BY i.ItemGroup, i.ItemCode;
END$$

-- =============================================================================
-- SP_Gridutama_BP: Daftar Business Partners / Supplier
-- =============================================================================
CREATE PROCEDURE SP_Gridutama_BP(
    IN p_nGrid     INT,
    IN p_nModuleId INT,
    IN p_cKeyword  VARCHAR(200)
)
BEGIN
    SELECT
        bp.BP_Code,
        bp.Name,
        bp.BPType,
        bp.Active,
        IFNULL(bp.Address, '') AS Address
    FROM Z_BusinessPartners bp
    WHERE bp.Active = 1
      AND (p_cKeyword = '' OR p_cKeyword IS NULL
           OR bp.Name    LIKE CONCAT('%', p_cKeyword, '%')
           OR bp.BP_Code LIKE CONCAT('%', p_cKeyword, '%'))
    ORDER BY bp.Name;
END$$

-- =============================================================================
-- SP_Cari_StockRM: Cari stok raw material
-- =============================================================================
CREATE PROCEDURE SP_Cari_StockRM(
    IN p_cSearch   VARCHAR(200),
    IN p_nDeptId   INT,
    IN p_cLocation VARCHAR(10),
    IN p_nSeries   INT
)
BEGIN
    SELECT
        i.ItemCode,
        i.ItemName,
        IFNULL(sp.SpecDescription, '-') AS Brand,
        CASE i.ItemGroup
            WHEN 3 THEN 'Electrical'
            WHEN 4 THEN 'Mechanical'
            WHEN 5 THEN 'Chemical'
            WHEN 6 THEN 'Safety'
            WHEN 8 THEN 'Office'
            ELSE 'General'
        END AS ItemGroup,
        IFNULL(i.ItemType, 'General') AS ItemType,
        IFNULL(u.Uom, 'PCS') AS UomName,
        IFNULL((
            SELECT SUM(rd.QtyTotal) FROM INV_MR_ReceiveDetail rd
            INNER JOIN INV_MR_Receive rh ON rd.TRX_UID = rh.TRX_UID
            WHERE rd.ItemCode = i.ItemCode
        ), 0) -
        IFNULL((
            SELECT SUM(id2.QtyOut) FROM INV_MR_IssuedDetail id2
            INNER JOIN INV_MR_Issued ih ON id2.TRX_UID = ih.TRX_UID
            WHERE id2.ItemCode = i.ItemCode
        ), 0) AS OnhandStock,
        i.InvMinStock AS MinStock,
        i.InvMaxStock AS MaxStock
    FROM FA_ItemMasterData i
    LEFT JOIN FA_mSpec07 sp ON i.Spec07  = sp.Id
    LEFT JOIN INV_mUOM   u  ON i.BaseUom = u.Id
    WHERE i.InventoryItem = 1 AND i.Active = 1
      AND i.ItemGroup IN (3,4,5,6,8)
      AND (p_cSearch = '' OR p_cSearch IS NULL
           OR i.ItemCode LIKE CONCAT('%', p_cSearch, '%')
           OR i.ItemName LIKE CONCAT('%', p_cSearch, '%'))
    ORDER BY i.ItemGroup, i.ItemCode;
END$$

-- =============================================================================
-- SP_Cari_ItemPOPR: Cari item dari PO/PR yang bisa diterima
-- =============================================================================
CREATE PROCEDURE SP_Cari_ItemPOPR(IN p_nDeptId INT)
BEGIN
    SELECT
        pod.LineUID,
        po.DocNo AS DocPurchase,
        po.TRX_Date,
        pod.ItemCode,
        IFNULL(m.ItemName, pod.ItemCode) AS ItemName,
        IFNULL(sp.SpecDescription, '-')  AS Brand,
        pod.QtyPO,
        IFNULL(pod.QtyReceived, 0)       AS QtyReceived,
        pod.QtyPO - IFNULL(pod.QtyReceived, 0) AS QtyRemain,
        pod.Price,
        IFNULL(u.Uom, 'PCS')             AS UomName,
        IFNULL(bp.Name, '-')             AS Vendor
    FROM FA_PurchaseOrderDetail pod
    INNER JOIN FA_PurchaseOrder po ON pod.DocNo = po.DocNo
    LEFT JOIN FA_ItemMasterData  m  ON pod.ItemCode  = m.ItemCode
    LEFT JOIN FA_mSpec07         sp ON m.Spec07       = sp.Id
    LEFT JOIN INV_mUOM           u  ON pod.UomId      = u.Id
    LEFT JOIN Z_BusinessPartners bp ON po.BP_Code     = bp.BP_Code
    WHERE po.LastDocStatus >= 2
      AND (pod.QtyPO - IFNULL(pod.QtyReceived, 0)) > 0
      AND (p_nDeptId = 0 OR po.DeptId = p_nDeptId)
    ORDER BY po.TRX_Date DESC, po.DocNo;
END$$

-- =============================================================================
-- SP_ZDocNumbering: Generate nomor dokumen baru
-- =============================================================================
CREATE PROCEDURE SP_ZDocNumbering(
    IN p_dDate   VARCHAR(20),
    IN p_nSeries INT
)
BEGIN
    DECLARE v_year    INT;
    DECLARE v_maxNum  INT;
    DECLARE v_docNum  INT;
    DECLARE v_prefix  VARCHAR(20);
    DECLARE v_docNo   VARCHAR(50);
    DECLARE v_noUnik  INT;

    SET v_year = YEAR(STR_TO_DATE(p_dDate, '%Y-%m-%d'));

    -- Ambil prefix dari Z_DocSeries
    SELECT IFNULL(Prefix, 'DOC') INTO v_prefix
    FROM Z_DocSeries WHERE DocSeries = p_nSeries LIMIT 1;

    -- Cari nomor terakhir
    SELECT IFNULL(MAX(DocNum), 0) INTO v_maxNum
    FROM ZDOC_RegisterNumber
    WHERE DocYear = v_year AND DocSeries = p_nSeries;

    SET v_docNum = v_maxNum + 1;
    SET v_noUnik = v_docNum;

    -- Format: PREFIX/YYYY/NNNN
    SET v_docNo = CONCAT(v_prefix, '/', v_year, '/', LPAD(v_docNum, 4, '0'));

    SELECT v_docNo AS DocNo, v_docNum AS DocNum, v_noUnik AS NoUnik;
END$$

-- =============================================================================
-- SP_ZDOC_SaveRegisterNumber: Simpan / reservasi nomor dokumen
-- =============================================================================
CREATE PROCEDURE SP_ZDOC_SaveRegisterNumber(
    IN p_year    INT,
    IN p_series  INT,
    IN p_docNum  INT,
    IN p_userId  INT
)
BEGIN
    INSERT INTO ZDOC_RegisterNumber (DocYear, DocSeries, DocNum, UserId, CreatedAt)
    VALUES (p_year, p_series, p_docNum, p_userId, NOW())
    ON DUPLICATE KEY UPDATE UserId = p_userId;
END$$

-- =============================================================================
-- SP_AddEdit_INV_RMIN: Load detail items Material Received untuk edit
-- =============================================================================
CREATE PROCEDURE SP_AddEdit_INV_RMIN(IN p_trxUid VARCHAR(36))
BEGIN
    SELECT
        d.TRX_UID,
        d.LineUID    AS LINE_UID,
        d.ItemCode,
        IFNULL(m.ItemName, d.ItemCode)        AS ItemName,
        IFNULL(sp.SpecDescription, '-')       AS Brand,
        d.QtyTotal,
        d.QtyPack,
        d.QtyPerPack,
        IFNULL(u.Uom, 'PCS')                  AS UnitContent,
        d.Price,
        d.Cur,
        IFNULL(d.DocPurchase, '')             AS DocPurchase,
        IFNULL(d.LineRemark, '')              AS LineRemark,
        IFNULL(d.ReceiveRemain, 0)            AS ReceiveRemain,
        d.UomContent
    FROM INV_MR_ReceiveDetail d
    LEFT JOIN FA_ItemMasterData m  ON d.ItemCode = m.ItemCode
    LEFT JOIN FA_mSpec07        sp ON m.Spec07   = sp.Id
    LEFT JOIN INV_mUOM          u  ON d.UomContent = u.Id
    WHERE d.TRX_UID = p_trxUid
    ORDER BY d.ItemCode;
END$$

-- =============================================================================
-- SP_AddEdit_INV_RMOUT: Load detail items Material Issued untuk edit
-- =============================================================================
CREATE PROCEDURE SP_AddEdit_INV_RMOUT(IN p_trxUid VARCHAR(36))
BEGIN
    SELECT
        d.TRX_UID,
        d.LineUID    AS LINE_UID,
        d.ItemCode,
        IFNULL(m.ItemName, d.ItemCode)       AS ItemName,
        IFNULL(sp.SpecDescription, '-')      AS Brand,
        d.QtyOut,
        d.QtyPack,
        d.QtyPerPack,
        IFNULL(u.Uom, 'PCS')                 AS UnitContent,
        d.Price,
        d.Cur,
        IFNULL(d.LineRemark, '')             AS LineRemark,
        d.UomOut
    FROM INV_MR_IssuedDetail d
    LEFT JOIN FA_ItemMasterData m  ON d.ItemCode = m.ItemCode
    LEFT JOIN FA_mSpec07        sp ON m.Spec07   = sp.Id
    LEFT JOIN INV_mUOM          u  ON d.UomOut   = u.Id
    WHERE d.TRX_UID = p_trxUid
    ORDER BY d.ItemCode;
END$$

-- =============================================================================
-- SP_Save_INV_RMIN: Simpan header Material Received (INSERT ON DUPLICATE)
-- =============================================================================
CREATE PROCEDURE SP_Save_INV_RMIN(
    IN p_trxUid         VARCHAR(36),
    IN p_trxDate        DATE,
    IN p_moduleId       INT,
    IN p_seriesNum      INT,
    IN p_docNum         INT,
    IN p_docNo          VARCHAR(50),
    IN p_refNumber      VARCHAR(100),
    IN p_location       VARCHAR(10),
    IN p_deptIdFrom     INT,
    IN p_deptIdTo       INT,
    IN p_remarks        VARCHAR(500),
    IN p_createdBy      INT,
    IN p_createdDate    DATETIME,
    IN p_editable       TINYINT,
    IN p_lastDocStatus  TINYINT
)
BEGIN
    DECLARE v_ds_name VARCHAR(100);
    DECLARE v_operator VARCHAR(100);

    SELECT IFNULL(DocDesc, 'Penerimaan Barang') INTO v_ds_name
    FROM Z_DocSeries WHERE DocSeries = p_seriesNum LIMIT 1;

    SELECT IFNULL(NamaUser, 'Unknown') INTO v_operator
    FROM Z_Users WHERE UserId = p_createdBy LIMIT 1;

    INSERT INTO INV_MR_Receive
        (TRX_UID, TRX_Date, ModuleId, SeriesNum, DocNum, DocNo, RefNumber,
         DocSeriesName, Location, DeptIdFrom, DeptIdTo, Remarks,
         CreatedBy, Operator, CreatedDate, Editable, LastDocStatus, DataStatus,
         updated_at, created_at)
    VALUES
        (p_trxUid, p_trxDate, p_moduleId, p_seriesNum, p_docNum, p_docNo, p_refNumber,
         v_ds_name, p_location, p_deptIdFrom, p_deptIdTo, p_remarks,
         p_createdBy, v_operator, p_createdDate, p_editable, p_lastDocStatus,
         CASE p_lastDocStatus WHEN 1 THEN 'Open Data' WHEN 2 THEN 'Printed' WHEN 3 THEN 'Dept Verified' ELSE 'Open Data' END,
         NOW(), NOW())
    ON DUPLICATE KEY UPDATE
        TRX_Date       = p_trxDate,
        RefNumber      = p_refNumber,
        DeptIdFrom     = p_deptIdFrom,
        DeptIdTo       = p_deptIdTo,
        Remarks        = p_remarks,
        Editable       = p_editable,
        LastDocStatus  = p_lastDocStatus,
        DataStatus     = CASE p_lastDocStatus WHEN 1 THEN 'Open Data' WHEN 2 THEN 'Printed' WHEN 3 THEN 'Dept Verified' ELSE 'Open Data' END,
        updated_at     = NOW();
END$$

-- =============================================================================
-- SP_Save_INV_RMIN_Detail: Simpan detail baris Material Received
-- =============================================================================
CREATE PROCEDURE SP_Save_INV_RMIN_Detail(
    IN p_trxUid      VARCHAR(36),
    IN p_lineUid     VARCHAR(36),
    IN p_lineUidJO   VARCHAR(36),
    IN p_itemCode    VARCHAR(20),
    IN p_itemName    VARCHAR(200),
    IN p_qtyPack     DECIMAL(10,2),
    IN p_unitPack    VARCHAR(20),
    IN p_qtyPerPack  DECIMAL(10,2),
    IN p_qtyTotal    DECIMAL(10,2),
    IN p_uomContent  SMALLINT,
    IN p_cur         SMALLINT,
    IN p_price       DECIMAL(18,2),
    IN p_qtyReject   DECIMAL(10,2),
    IN p_uomReject   SMALLINT,
    IN p_lineRemark  VARCHAR(200),
    IN p_batch       VARCHAR(50)
)
BEGIN
    INSERT INTO INV_MR_ReceiveDetail
        (LineUID, TRX_UID, LineUIDJO, ItemCode, QtyTotal, QtyPack, QtyPerPack,
         UomContent, Price, Cur, QtyReject, LineRemark, Batch, ReceiveRemain)
    VALUES
        (p_lineUid, p_trxUid, p_lineUidJO, p_itemCode, p_qtyTotal, p_qtyPack, p_qtyPerPack,
         p_uomContent, p_price, p_cur, p_qtyReject, p_lineRemark, p_batch, 0)
    ON DUPLICATE KEY UPDATE
        QtyTotal   = p_qtyTotal,
        Price      = p_price,
        LineRemark = p_lineRemark;
END$$

-- =============================================================================
-- SP_Save_INV_RMOUT: Simpan header Material Issued
-- =============================================================================
CREATE PROCEDURE SP_Save_INV_RMOUT(
    IN p_trxUid        VARCHAR(36),
    IN p_trxDate       DATE,
    IN p_moduleId      INT,
    IN p_seriesNum     INT,
    IN p_docNum        INT,
    IN p_docNo         VARCHAR(50),
    IN p_bpCode        VARCHAR(20),
    IN p_reffNo        VARCHAR(100),
    IN p_vehicleNo     VARCHAR(30),
    IN p_driverName    VARCHAR(100),
    IN p_location      VARCHAR(10),
    IN p_deptIdFrom    INT,
    IN p_deptIdTo      INT,
    IN p_remarks       VARCHAR(500),
    IN p_createdBy     INT,
    IN p_createdDate   DATETIME,
    IN p_editable      TINYINT,
    IN p_lastDocStatus TINYINT
)
BEGIN
    DECLARE v_ds_name VARCHAR(100);

    SELECT IFNULL(DocDesc, 'Pengeluaran Barang') INTO v_ds_name
    FROM Z_DocSeries WHERE DocSeries = p_seriesNum LIMIT 1;

    INSERT INTO INV_MR_Issued
        (TRX_UID, TRX_Date, ModuleId, SeriesNum, DocNum, DocNo, ReffNo,
         DocSeriesName, BP_Code, VehicleNo, DriverName, Location,
         DeptIdFrom, DeptIdTo, Remarks, CreatedBy, CreatedDate,
         Editable, LastDocStatus, DataStatus, updated_at, created_at)
    VALUES
        (p_trxUid, p_trxDate, p_moduleId, p_seriesNum, p_docNum, p_docNo, p_reffNo,
         v_ds_name, p_bpCode, p_vehicleNo, p_driverName, p_location,
         p_deptIdFrom, p_deptIdTo, p_remarks, p_createdBy, p_createdDate,
         p_editable, p_lastDocStatus,
         CASE p_lastDocStatus WHEN 1 THEN 'Open Data' WHEN 2 THEN 'Printed' WHEN 3 THEN 'Dept Verified' ELSE 'Open Data' END,
         NOW(), NOW())
    ON DUPLICATE KEY UPDATE
        TRX_Date      = p_trxDate,
        ReffNo        = p_reffNo,
        BP_Code       = p_bpCode,
        VehicleNo     = p_vehicleNo,
        DriverName    = p_driverName,
        DeptIdFrom    = p_deptIdFrom,
        DeptIdTo      = p_deptIdTo,
        Remarks       = p_remarks,
        Editable      = p_editable,
        LastDocStatus = p_lastDocStatus,
        DataStatus    = CASE p_lastDocStatus WHEN 1 THEN 'Open Data' WHEN 2 THEN 'Printed' WHEN 3 THEN 'Dept Verified' ELSE 'Open Data' END,
        updated_at    = NOW();
END$$

-- =============================================================================
-- SP_Save_INV_RMOUT_Detail: Simpan detail baris Material Issued
-- =============================================================================
CREATE PROCEDURE SP_Save_INV_RMOUT_Detail(
    IN p_trxUid     VARCHAR(36),
    IN p_lineUid    VARCHAR(36),
    IN p_lineUidJO  VARCHAR(36),
    IN p_itemCode   VARCHAR(20),
    IN p_qtyPack    DECIMAL(10,2),
    IN p_unitPack   VARCHAR(20),
    IN p_qtyPerPack DECIMAL(10,2),
    IN p_qtyOut     DECIMAL(10,2),
    IN p_uomOut     SMALLINT,
    IN p_cur        SMALLINT,
    IN p_price      DECIMAL(18,2),
    IN p_lineRemark VARCHAR(200)
)
BEGIN
    INSERT INTO INV_MR_IssuedDetail
        (LineUID, TRX_UID, LineUIDJO, ItemCode, QtyOut, QtyPack, QtyPerPack,
         UnitPack, UomOut, Price, Cur, LineRemark)
    VALUES
        (p_lineUid, p_trxUid, p_lineUidJO, p_itemCode, p_qtyOut, p_qtyPack, p_qtyPerPack,
         p_unitPack, p_uomOut, p_price, p_cur, p_lineRemark)
    ON DUPLICATE KEY UPDATE
        QtyOut     = p_qtyOut,
        Price      = p_price,
        LineRemark = p_lineRemark;
END$$

-- =============================================================================
-- SP_ZTRX_LogStatus: Ambil log transaksi untuk dokumen
-- =============================================================================
CREATE PROCEDURE SP_ZTRX_LogStatus(
    IN p_trxUid VARCHAR(36),
    IN p_nMode  INT
)
BEGIN
    SELECT
        l.id,
        l.TRX_UID,
        l.IdAction,
        CASE l.IdAction
            WHEN 1 THEN 'Open Data'
            WHEN 2 THEN 'Print'
            WHEN 3 THEN 'Dept Approved'
            WHEN 4 THEN 'Verified'
            WHEN 9 THEN 'Cancelled'
            ELSE 'Action #' || l.IdAction
        END                        AS ActionName,
        l.DateTimeAction,
        IFNULL(u.NamaUser, 'System') AS UserName,
        l.UserId
    FROM ZLOG_Tran l
    LEFT JOIN Z_Users u ON l.UserId = u.UserId
    WHERE l.TRX_UID = p_trxUid
    ORDER BY l.DateTimeAction ASC;
END$$

-- =============================================================================
-- SP_Gridutama_INV_MR_KARTUSTOCK: Stock card per item
-- =============================================================================
CREATE PROCEDURE SP_Gridutama_INV_MR_KARTUSTOCK(
    IN p_itemCode  VARCHAR(20),
    IN p_dateFrom  VARCHAR(20),
    IN p_dateTo    VARCHAR(20),
    IN p_nDeptId   INT
)
BEGIN
    -- Combine received and issued into chronological stock card
    SELECT
        DocNo,
        DocDate,
        TglEntry,
        QtyIN,
        QtyOUT,
        '' AS CutOffIn,
        '' AS CutOffOut
    FROM (
        -- Received lines
        SELECT
            h.DocNo,
            h.TRX_Date    AS DocDate,
            h.CreatedDate AS TglEntry,
            d.QtyTotal    AS QtyIN,
            0             AS QtyOUT,
            1             AS SortOrder
        FROM INV_MR_ReceiveDetail d
        INNER JOIN INV_MR_Receive h ON d.TRX_UID = h.TRX_UID
        WHERE d.ItemCode = p_itemCode
          AND h.TRX_Date BETWEEN STR_TO_DATE(p_dateFrom, '%Y-%m-%d')
                             AND STR_TO_DATE(p_dateTo,   '%Y-%m-%d')

        UNION ALL

        -- Issued lines
        SELECT
            h.DocNo,
            h.TRX_Date    AS DocDate,
            h.CreatedDate AS TglEntry,
            0             AS QtyIN,
            d.QtyOut      AS QtyOUT,
            2             AS SortOrder
        FROM INV_MR_IssuedDetail d
        INNER JOIN INV_MR_Issued h ON d.TRX_UID = h.TRX_UID
        WHERE d.ItemCode = p_itemCode
          AND h.TRX_Date BETWEEN STR_TO_DATE(p_dateFrom, '%Y-%m-%d')
                             AND STR_TO_DATE(p_dateTo,   '%Y-%m-%d')
    ) stk
    ORDER BY DocDate ASC, SortOrder ASC, DocNo ASC;
END$$

-- =============================================================================
-- SP_Gridutama_INV_MR_PRICE: Price history per item dari penerimaan
-- =============================================================================
CREATE PROCEDURE SP_Gridutama_INV_MR_PRICE(
    IN p_itemCode VARCHAR(20),
    IN p_dateFrom VARCHAR(20),
    IN p_dateTo   VARCHAR(20),
    IN p_nDeptId  INT
)
BEGIN
    SELECT
        h.DocNo,
        h.TRX_Date,
        d.ItemCode,
        IFNULL(m.ItemName, d.ItemCode)   AS ItemName,
        d.Price                          AS ItemPrice,
        d.QtyTotal                       AS QtyPO,
        IFNULL(u.Uom, 'PCS')             AS Uom,
        d.QtyTotal * d.Price             AS SubTotalFinal,
        IFNULL(bp.Name, '-')             AS Vendor
    FROM INV_MR_ReceiveDetail d
    INNER JOIN INV_MR_Receive    h  ON d.TRX_UID  = h.TRX_UID
    LEFT JOIN  FA_ItemMasterData m  ON d.ItemCode  = m.ItemCode
    LEFT JOIN  INV_mUOM          u  ON d.UomContent = u.Id
    LEFT JOIN  Z_BusinessPartners bp ON h.BP_Code  = bp.BP_Code
    WHERE d.ItemCode = p_itemCode
      AND h.TRX_Date BETWEEN STR_TO_DATE(p_dateFrom, '%Y-%m-%d')
                         AND STR_TO_DATE(p_dateTo,   '%Y-%m-%d')
      AND d.Price > 0
    ORDER BY h.TRX_Date DESC;
END$$

DELIMITER ;

-- =============================================================================
-- Verify: tampilkan semua SPs dan Views yang dibuat
-- =============================================================================
-- Additional helper procedures for demo completeness
DELIMITER $$

-- SP_ZUserAuthGive: simplified helper returning module/action placeholders
DROP PROCEDURE IF EXISTS SP_ZUserAuthGive;
CREATE PROCEDURE SP_ZUserAuthGive(IN p_userId INT, IN p_nType INT, IN p_mode VARCHAR(50))
BEGIN
    IF p_nType = 1 THEN
        SELECT ModuleId AS Id, 'Module' AS Name, 1 AS CanOpen FROM Z_UserModules WHERE UserId = p_userId LIMIT 0;
    ELSE
        SELECT 1 AS ActionId, 'Open' AS ActionName, 1 AS CanPerform;
    END IF;
END$$

-- SP_ZUserAuthDOC: simplified document permission stub
DROP PROCEDURE IF EXISTS SP_ZUserAuthDOC;
CREATE PROCEDURE SP_ZUserAuthDOC(IN p_userId INT, IN p_nType INT, IN p_userName VARCHAR(100))
BEGIN
    SELECT DocSeries, DocDesc, Prefix FROM Z_DocSeries WHERE DocSeries IN (SELECT DocSeries FROM Z_UserDocSeries WHERE UserId = p_userId);
END$$

-- SP_ZMODULE_ListActionGET: return default actions for a module/user
DROP PROCEDURE IF EXISTS SP_ZMODULE_ListActionGET;
CREATE PROCEDURE SP_ZMODULE_ListActionGET(IN p_nModuleId INT, IN p_nUserId INT)
BEGIN
    SELECT 1 AS ActionId, 'Open' AS ActionName, 1 AS CanPerform
    UNION ALL SELECT 2, 'Add', 1
    UNION ALL SELECT 3, 'Edit', 1
    UNION ALL SELECT 4, 'Delete', IF(p_nUserId = 1, 1, 0)
    UNION ALL SELECT 5, 'Print', 1;
END$$

-- SP_Save_ApproveRMIN: perform minimal approve flow for inter-warehouse
DROP PROCEDURE IF EXISTS SP_Save_ApproveRMIN;
CREATE PROCEDURE SP_Save_ApproveRMIN(
    IN p_userId INT,
    IN p_seriesTerima INT,
    IN p_oldTrxUid VARCHAR(36),
    IN p_oldDocNo VARCHAR(50),
    IN p_newTrxUid VARCHAR(36),
    IN p_newDocNo VARCHAR(50),
    IN p_newDocNum INT,
    IN p_deptIdTo INT
)
BEGIN
    -- Mark old Issued document as Dept Verified
    UPDATE INV_MR_Issued SET LastDocStatus = 3, DataStatus = 'Dept Verified' WHERE TRX_UID = p_oldTrxUid;

    -- Insert new Receive header (basic fields)
    INSERT INTO INV_MR_Receive (TRX_UID, TRX_Date, ModuleId, SeriesNum, DocNum, DocNo, RefNumber, DocSeriesName, Location, DeptIdFrom, DeptIdTo, Remarks, CreatedBy, CreatedDate, Editable, LastDocStatus, DataStatus, updated_at, created_at)
    SELECT p_newTrxUid, CURDATE(), 83, p_seriesTerima, p_newDocNum, p_newDocNo, p_oldDocNo, IFNULL((SELECT DocDesc FROM Z_DocSeries WHERE DocSeries = p_seriesTerima LIMIT 1), 'Receive'), 'SKI', 0, p_deptIdTo, '', p_userId, NOW(), 0, 3, 'Dept Verified', NOW(), NOW()
    FROM DUAL
    WHERE NOT EXISTS (SELECT 1 FROM INV_MR_Receive WHERE TRX_UID = p_newTrxUid LIMIT 1);

    -- Copy issued details into receive details (QtyOut -> QtyTotal)
    INSERT IGNORE INTO INV_MR_ReceiveDetail (LineUID, TRX_UID, ItemCode, QtyTotal, QtyPack, QtyPerPack, UomContent, Price, Cur, DocPurchase, LineRemark, ReceiveRemain)
    SELECT UUID(), p_newTrxUid, d.ItemCode, d.QtyOut, d.QtyPack, d.QtyPerPack, d.UomOut, d.Price, d.Cur, '', CONCAT('Copied from issue ', p_oldDocNo), d.QtyOut
    FROM INV_MR_IssuedDetail d
    WHERE d.TRX_UID = p_oldTrxUid;

    -- Insert log entries
    INSERT INTO ZLOG_Tran (TRX_UID, IdAction, UserId, DateTimeAction) VALUES (p_oldTrxUid, 3, p_userId, NOW());
    INSERT INTO ZLOG_Tran (TRX_UID, IdAction, UserId, DateTimeAction) VALUES (p_newTrxUid, 1, p_userId, NOW());

    -- Return simple result
    SELECT 'OK' AS Status, p_newTrxUid AS NewTrxUid, p_newDocNo AS NewDocNo;
END$$

DELIMITER ;

SELECT
    ROUTINE_NAME AS SP_Name,
    ROUTINE_TYPE AS Type,
    CREATED
FROM INFORMATION_SCHEMA.ROUTINES
WHERE ROUTINE_SCHEMA = DATABASE()
ORDER BY ROUTINE_TYPE, ROUTINE_NAME;

SELECT TABLE_NAME AS ViewName
FROM INFORMATION_SCHEMA.VIEWS
WHERE TABLE_SCHEMA = DATABASE();
