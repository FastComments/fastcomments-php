# CreateQuestionConfigBody

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**name** | **string** |  |
**question** | **string** |  |
**help_text** | **string** |  | [optional]
**type** | **string** | One of nps, slider, star, thumbs, choice, multi, emoji, scale. choice, multi, emoji and scale take their labels from customOptions (choice/multi 2-20 options, emoji/scale 3-7). |
**num_stars** | **float** |  | [optional]
**min** | **float** |  | [optional]
**max** | **float** |  | [optional]
**default_value** | **float** |  | [optional]
**label_negative** | **string** |  | [optional]
**label_positive** | **string** |  | [optional]
**custom_options** | [**\FastComments\Client\Model\CreateQuestionConfigBodyCustomOptionsInner[]**](CreateQuestionConfigBodyCustomOptionsInner.md) |  | [optional]
**sub_question_ids** | **string[]** |  | [optional]
**always_show_sub_questions** | **bool** |  | [optional]
**sub_question_conditions** | [**\FastComments\Client\Model\SubQuestionCondition[]**](SubQuestionCondition.md) | Show a sub-question only when this question&#39;s answer matches its rule. | [optional]
**comment_box_condition** | [**\FastComments\Client\Model\QuestionCondition**](QuestionCondition.md) |  | [optional]
**comment_box_prompt** | **string** | Comment box placeholder when commentBoxCondition reveals it. | [optional]
**reporting_order** | **float** |  |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
