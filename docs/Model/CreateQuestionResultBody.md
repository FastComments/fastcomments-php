# CreateQuestionResultBody

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**url_id** | **string** |  |
**value** | **float** | Required unless values is given. For multi-choice questions this is derived from values. | [optional]
**values** | **float[]** | Selected option indexes for multi-choice questions. | [optional]
**question_id** | **string** |  |
**anon_user_id** | **string** |  | [optional]
**user_id** | **string** |  | [optional]
**comment_id** | **string** |  | [optional]
**meta** | [**\FastComments\Client\Model\MetaItem[]**](MetaItem.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
