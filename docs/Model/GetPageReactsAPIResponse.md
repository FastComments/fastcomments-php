# GetPageReactsAPIResponse

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**reason** | **string** |  | [optional]
**code** | **string** |  | [optional]
**users** | [**\FastComments\Client\Model\PageCustomReactUser[]**](PageCustomReactUser.md) | One entry per react, most recent first. Present when includeUserInfo is passed. Capped at 100 reacts. | [optional]
**counts** | **array<string,float>** | Construct a type with a set of properties K of type T | [optional]
**status** | **string** |  |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
