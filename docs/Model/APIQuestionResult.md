# APIQuestionResult

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** |  |
**tenant_id** | **string** |  |
**url_id** | **string** |  | [optional]
**anon_user_id** | **string** |  | [optional]
**user_id** | **string** |  | [optional]
**created_at** | **\DateTime** |  | [optional]
**value** | **int** | The answer. For multi-choice questions this is the number of selected options and the options are in values. | [optional]
**values** | **float[]** | Selected option indexes, multi-choice questions only. | [optional]
**comment_id** | **string** |  | [optional]
**question_id** | **string** |  |
**meta** | [**\FastComments\Client\Model\MetaItem[]**](MetaItem.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
