# Stored Procedures Mapping

## Material Received (Module 7 / 83)
| Function | Stored Procedure | Parameters | Description |
|----------|------------------|------------|-------------|
| List Grid | `SP_Gridutama_RMIN` | @nJenisTrx, @nDept, @cLocID, @dDateFrom, @dDateTo, @nProcessID, @nDeptID | Get list of received documents |
| Add/Edit | `SP_AddEdit_INV_RMIN` | TBD | Add or edit received document |
| Save Header | `SP_Save_INV_RMIN` | TBD | Save received document header |
| Save Detail | `SP_Save_INV_RMIN_Detail` | TBD | Save received document detail items |
| Generate DocNo | `SP_ZDocNumbering` | @nSeries, @dDate | Generate document number |
| Item Search | `SP_Cari_ItemPOPR` | @cKeyword | Search items for purchase order/receive |
| Department List | `V_HR_mOrganization` | - | View for organization/department list |
| Register DocNo | `SP_ZDOC_SaveRegisterNumber` | TBD | Register document number |
| Document Series | `SP_ZOpenDocSeries` | @UserId, @ModulId | Get filtered document series |
| Suppliers | TBD | - | Get supplier list |

## Material Issued (Module 8 / 84)
| Function | Stored Procedure | Parameters | Description |
|----------|------------------|------------|-------------|
| List Grid | `SP_Gridutama_RMOUT` | @nJenisTrx, @nDept, @cLocID, @dDateFrom, @dDateTo, @nProcessID, @nDeptID | Get list of issued documents |
| Add/Edit | `SP_AddEdit_INV_RMOUT` | TBD | Add or edit issued document |
| Save Header | `SP_Save_INV_RMOUT` | TBD | Save issued document header |
| Save Detail | `SP_Save_INV_RMOUT_Detail` | TBD | Save issued document detail items |
| Generate DocNo | `SP_ZDocNumbering` | @nSeries, @dDate | Generate document number |
| Item Search | `SP_Cari_StockRM` | @cKeyword, @nDeptId, @cLokasi, @nSeries | Search stock items for issue |
| Department List | `V_HR_mOrganization` | - | View for organization/department list |
| Register DocNo | `SP_ZDOC_SaveRegisterNumber` | TBD | Register document number |
| Document Series | `SP_ZOpenDocSeries` | @UserId, @ModulId | Get filtered document series |
| ShipTo | TBD | - | Get ship to addresses |
| Vehicles | TBD | - | Get vehicle list |
| Drivers | TBD | - | Get driver list |

## Notes
- **SP_ZDocNumbering**: Shared between modules, series number determines the document type
- **SP_ZOpenDocSeries**: Filters available document series by user and module
- **SP_Cari_ItemPOPR**: Used for Material Received (shows PO items)
- **SP_Cari_StockRM**: Used for Material Issued (shows stock items with pack/content info)
- Module IDs: Received=7 (series 83), Issued=8 (series 84)

## SP_Cari_StockRM Return Columns
```
Choice, ItemCode, ItemName, Brand, StockPack, UnitPack, StockContent, 
UnitContent, UomPack, UomContent, DocNo, LineUID
```

## SP_Cari_ItemPOPR Return Columns  
```
Choice, ItemCode, ItemName, Brand, QtyPO, QtyReceived, Outstanding, 
UomPO, UnitPO, Vendor, DocPurchase, ItemRemarks, LineUIDPO, Cur, Price, DeptId
```
