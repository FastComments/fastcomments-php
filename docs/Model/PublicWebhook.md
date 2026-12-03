# PublicWebhook

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** |  |
**url** | **string** |  |
**event** | [**\FastComments\Client\Model\WebhookEventName**](WebhookEventName.md) |  |
**domain** | **string** |  |
**method** | [**\FastComments\Client\Model\WebhookHTTPMethod**](WebhookHTTPMethod.md) |  |
**source** | [**\FastComments\Client\Model\WebhookSource**](WebhookSource.md) |  |
**enabled** | **bool** |  |
**created_at** | **\DateTime** |  |
**last_success_at** | **\DateTime** |  | [optional]
**last_failure_at** | **\DateTime** |  | [optional]
**failing_since** | **\DateTime** |  | [optional]
**disabled_at** | **\DateTime** |  | [optional]
**disabled_reason** | **string** |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
