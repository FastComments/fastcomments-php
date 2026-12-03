# APIQuestionConfig

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** |  |
**tenant_id** | **string** |  |
**name** | **string** |  |
**question** | **string** |  |
**help_text** | **string** |  | [optional]
**created_at** | **\DateTime** |  | [optional]
**created_by** | **string** |  | [optional]
**used_count** | **float** |  | [optional]
**last_used** | **\DateTime** |  | [optional]
**type** | **string** | One of nps, slider, star, thumbs, choice, multi, emoji, scale. Answers: nps 0-10, slider min-max, star 1-numStars, thumbs 1 (up) or 0 (down), choice &#x3D; option index, multi &#x3D; option indexes (values), emoji/scale &#x3D; option index + 1. |
**num_stars** | **float** |  | [optional]
**min** | **float** |  | [optional]
**max** | **float** |  | [optional]
**default_value** | **float** |  | [optional]
**label_negative** | **string** |  | [optional]
**label_positive** | **string** |  | [optional]
**custom_options** | [**\FastComments\Client\Model\APIQuestionConfigOption[]**](APIQuestionConfigOption.md) | Option labels for choice, multi, emoji and scale questions. | [optional]
**sub_question_ids** | **string[]** |  | [optional]
**always_show_sub_questions** | **bool** |  | [optional]
**sub_question_conditions** | [**\FastComments\Client\Model\SubQuestionCondition[]**](SubQuestionCondition.md) | Sub-questions listed here only show when this question&#39;s answer matches. Others always show. | [optional]
**comment_box_condition** | [**\FastComments\Client\Model\QuestionCondition**](QuestionCondition.md) | When set, the comment box only shows when this question&#39;s answer matches. | [optional]
**comment_box_prompt** | **string** | Placeholder for the comment box when commentBoxCondition reveals it. | [optional]
**reporting_order** | **float** |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
