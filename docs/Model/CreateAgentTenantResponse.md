# CreateAgentTenantResponse

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**status** | [**\FastComments\Client\Model\APIStatus**](APIStatus.md) |  |
**tenant_id** | **string** | Pass as tenantId on every API and MCP call. |
**api_key** | **string** | Full-access key for this tenant. Works immediately. Keep it secret. |
**claim_url** | **string** | Give this to the human. Opening it while logged in attaches the tenant to their account. |
**expires_at** | **string** | ISO date. The tenant and its key are deleted at this time unless claimed. |
**api_base_url** | **string** |  |
**mcp_url** | **string** |  |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
