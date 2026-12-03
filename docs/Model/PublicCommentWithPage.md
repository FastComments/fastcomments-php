# PublicCommentWithPage

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**_id** | **string** |  |
**user_id** | **string** |  | [optional]
**commenter_name** | **string** |  |
**commenter_link** | **string** |  | [optional]
**comment_html** | **string** |  |
**parent_id** | **string** |  | [optional]
**date** | **\DateTime** |  |
**votes** | **int** |  | [optional]
**votes_up** | **int** |  | [optional]
**votes_down** | **int** |  | [optional]
**verified** | **bool** |  |
**avatar_src** | **string** |  | [optional]
**has_images** | **bool** |  | [optional]
**is_by_admin** | **bool** |  | [optional]
**is_by_moderator** | **bool** |  | [optional]
**is_pinned** | **bool** |  | [optional]
**is_locked** | **bool** |  | [optional]
**display_label** | **string** |  | [optional]
**rating** | **float** |  | [optional]
**badges** | [**\FastComments\Client\Model\CommentUserBadgeInfo[]**](CommentUserBadgeInfo.md) |  | [optional]
**view_count** | **int** |  | [optional]
**is_deleted** | **bool** |  | [optional]
**is_deleted_user** | **bool** |  | [optional]
**is_spam** | **bool** |  | [optional]
**anon_user_id** | **string** |  | [optional]
**feedback_ids** | **string[]** |  | [optional]
**poll** | [**\FastComments\Client\Model\CommentPoll**](CommentPoll.md) |  | [optional]
**requires_verification** | **bool** |  | [optional]
**edit_key** | **string** |  | [optional]
**approved** | **bool** |  | [optional]
**tenant_id** | **string** |  | [optional]
**url_id** | **string** |  | [optional]
**url** | **string** |  | [optional]
**page_title** | **string** |  | [optional]
**is_blocked** | **bool** |  | [optional]
**is_flagged** | **bool** |  | [optional]
**is_voted_up** | **bool** |  | [optional]
**is_voted_down** | **bool** |  | [optional]
**my_vote_id** | **string** |  | [optional]
**my_poll_votes** | **string[]** | Ids of the options the current viewer voted for on this comment&#39;s poll. Only set when polls are enabled and they have voted. | [optional]
**is_unread** | **bool** |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
