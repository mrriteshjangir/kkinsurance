# Provider configuration

Configure NEWS_API_KEY in the deployment process environment. Do not commit active provider keys or passwords. PHP reads process environment variables directly; a .env file is not loaded automatically.

Rotate previously committed credentials with their providers and update all consumers before revoking old keys. Provider account permissions and delivery/response behavior still require staging verification using replacement credentials.

Missing news credentials leave the optional news feed empty; missing SMTP credentials make the mail function return false. SMTP TLS certificate and hostname checks are enabled.
