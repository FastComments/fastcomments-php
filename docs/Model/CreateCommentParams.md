# CreateCommentParams

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**date** | **int** |  | [optional]
**local_date_string** | **string** |  | [optional]
**local_date_hours** | **int** |  | [optional]
**commenter_name** | **string** |  |
**commenter_email** | **string** |  | [optional]
**commenter_link** | **string** |  | [optional]
**comment** | **string** |  |
**product_id** | **int** |  | [optional]
**user_id** | **string** |  | [optional]
**avatar_src** | **string** |  | [optional]
**parent_id** | **string** |  | [optional]
**mentions** | [**\FastComments\Client\Model\CommentUserMentionInfo[]**](CommentUserMentionInfo.md) |  | [optional]
**hash_tags** | [**\FastComments\Client\Model\CommentUserHashTagInfo[]**](CommentUserHashTagInfo.md) |  | [optional]
**page_title** | **string** |  | [optional]
**is_from_my_account_page** | **bool** |  | [optional]
**url** | **string** |  |
**url_id** | **string** |  |
**meta** | **object** |  | [optional]
**moderation_group_ids** | **string[]** |  | [optional]
**rating** | **float** |  | [optional]
**from_offline_restore** | **bool** |  | [optional]
**autoplay_delay_ms** | **int** |  | [optional]
**feedback_ids** | **string[]** |  | [optional]
**question_values** | [**array<string,\FastComments\Client\Model\RecordStringStringOrNumberOrNumberArrayValue>**](RecordStringStringOrNumberOrNumberArrayValue.md) | Construct a type with a set of properties K of type T | [optional]
**poll** | [**\FastComments\Client\Model\CommentPollInput**](CommentPollInput.md) |  | [optional]
**tos** | **bool** |  | [optional]
**bot_id** | **string** |  | [optional]
**approved** | **bool** |  | [optional]
**domain** | **string** |  | [optional]
**ip** | **string** |  | [optional]
**is_pinned** | **bool** |  | [optional]
**locale** | **string** | Example: en_us |
**reviewed** | **bool** |  | [optional]
**verified** | **bool** |  | [optional]
**votes** | **int** |  | [optional]
**votes_down** | **int** |  | [optional]
**votes_up** | **int** |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
