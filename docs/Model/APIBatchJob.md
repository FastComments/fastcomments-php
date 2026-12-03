# APIBatchJob

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**page_migration_undo_result** | [**\FastComments\Client\Model\PageMigrationUndoCounts**](PageMigrationUndoCounts.md) |  | [optional]
**undo_id** | **string** | migrate-pages: set once the job has finished. Pass to POST /api/v1/pages/migrations/{undoId}/undo within 90 days. undo-page-migration: the migration being undone. | [optional]
**page_migration_results** | [**\FastComments\Client\Model\APIBatchJobPageMigrationResultsInner[]**](APIBatchJobPageMigrationResultsInner.md) | migrate-pages: one entry per finished migration, in request order. | [optional]
**total_count** | **int** | Total work, when known up front. | [optional]
**processed_count** | **int** | Work done so far. The unit depends on the type: migrations finished for migrate-pages, records restored for undo-page-migration, rows for imports and exports. |
**completed_at** | **\DateTime** |  | [optional]
**created_at** | **\DateTime** |  |
**status** | **string** | requested, running, success or failed. |
**type** | **string** | For example migrate-pages, undo-page-migration, export, import. |
**id** | **string** |  |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
