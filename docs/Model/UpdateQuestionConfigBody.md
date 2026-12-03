# UpdateQuestionConfigBody

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**name** | **string** |  | [optional]
**question** | **string** |  | [optional]
**help_text** | **string** |  | [optional]
**type** | **string** | One of nps, slider, star, thumbs, choice, multi, emoji, scale. | [optional]
**num_stars** | **float** |  | [optional]
**min** | **float** |  | [optional]
**max** | **float** |  | [optional]
**default_value** | **float** |  | [optional]
**label_negative** | **string** |  | [optional]
**label_positive** | **string** |  | [optional]
**custom_options** | [**\FastComments\Client\Model\CreateQuestionConfigBodyCustomOptionsInner[]**](CreateQuestionConfigBodyCustomOptionsInner.md) |  | [optional]
**sub_question_ids** | **string[]** |  | [optional]
**always_show_sub_questions** | **bool** |  | [optional]
**sub_question_conditions** | [**\FastComments\Client\Model\SubQuestionCondition[]**](SubQuestionCondition.md) |  | [optional]
**comment_box_condition** | [**\FastComments\Client\Model\QuestionCondition**](QuestionCondition.md) |  | [optional]
**comment_box_prompt** | **string** |  | [optional]
**reporting_order** | **float** |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
