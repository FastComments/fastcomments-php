# PageMigrationUndoCounts

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**restored** | **int** | Records put back to their pre-migration values. |
**skipped** | **int** | Records left alone because they changed after the migration, or no longer exist. |
**not_restorable** | **int** | Records a page merge or duplicate cleanup deleted during the migration. These cannot be brought back. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
