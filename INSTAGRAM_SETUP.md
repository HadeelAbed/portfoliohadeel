# Instagram automation — setup and verification

The portfolio contains a single-account, administrator-only Instagram automation module. It uses the official Instagram API with Instagram Login, not passwords or browser automation.

## Local setup

1. Install the existing PHP dependencies and configure the project's normal Laravel database.
2. Run `php artisan migrate` (use `--force` only on the intended production installation). This adds three tables without modifying existing portfolio data.
3. Open `/admin/instagram` while signed in as administrator.

## Meta configuration (before enabling automation)

1. Create/configure a Meta app with the Instagram API with Instagram Login and a professional Creator or Business account that is eligible to grant permissions.
2. Set the exact HTTPS OAuth Redirect URI shown in the module in the Instagram login configuration. Register the Webhook Callback URL shown there on the Instagram webhook object.
3. Add these values to the server `.env`, never commit or disclose actual secrets:
   - `INSTAGRAM_APP_ID` and `INSTAGRAM_APP_SECRET`: Instagram Login app credentials from the app dashboard.
   - `INSTAGRAM_WEBHOOK_SECRET`: the Meta app's signing secret used to validate the X-Hub-Signature-256 webhook header.
   - `INSTAGRAM_VERIFY_TOKEN`: a unique, random secret that matches the one configured when verifying the webhook.
   - `INSTAGRAM_REDIRECT_URI`: the exact HTTPS redirect URI if different from the configured Laravel route.
   - `INSTAGRAM_API_VERSION`: use an API version supported by the Meta app (default v27.0).
4. Clear Laravel's configuration cache after editing server configuration: `php artisan config:clear`.
5. Subscribe to `comments` and `messages`. The app requests `instagram_business_basic`, `instagram_business_manage_comments`, `instagram_business_manage_messages`, and `instagram_business_manage_insights`. Complete App Review/Advanced Access if Meta requires it for the real account and intended use. Follow any app-role/tester instructions in the dashboard. Reconnect an existing token to grant the new Insights permission.
6. Use **ربط Instagram** to authorize the account. The resulting long-lived token is encrypted by Laravel. The automation is initially disabled. If subscription is not confirmed, use **إعادة اشتراك الأحداث** after correcting permissions.
7. Verify that the server accepts public HTTPS GET and signed POST requests from Meta without a web login, JS browser challenge, or caching. Free hosting with a browser-only challenge may not work for Webhooks; in that case use a suitable HTTPS server rather than weakening the signature check.
8. Create a rule against one of the latest 50 account media items or choose direct messages. Set the keyword and reply; optionally set a public comment reply. Enable the specific rule and then enable global automation. Test with a separate eligible Instagram account before relying on it.

## Safety and limits

- The webhook verifies a cryptographic signature and only acts for the linked, enabled, non-expired account. It ignores self messages / echoes and matches normalized whole words/phrases.
- One matching rule is selected in creation order. Unique event reservations prevent duplicate sends; uncertain failures are logged and not retried automatically to avoid repeating a private message. Public replies occur only after the private send is confirmed. No incoming message text is stored.
- Instagram can restrict delivery (privacy, eligibility, timing, permissions, or rate limits). A comment cannot authorize unrelated unsolicited messages. The private response is limited to the officially permitted interaction; subsequent normal DMs observe the messaging window.
- The implementation is synchronous and intended for a personal account at modest volumes. For larger volumes use a durable queue worker and review retry/acknowledgement behavior. A production host must be reachable by Meta.
- The long-lived access token must be refreshed while valid. Use the refresh button or reconnect if expired. Disconnecting removes local rules/token/logs; to revoke authorization remotely, also remove the app through Instagram/Meta's connected-app settings.
- The included tests use HTTP fakes and signed mock events. Live OAuth, app permissions and delivery still require real Meta configuration and an end-to-end test.

## Branding

The shared `public/css/hadeel-brand.css` applies #f2efe9, #9f576f, #b96d88, the provided 29LT Riwaya TTF for major Arabic headings only, and the supplied dove SVG. Existing body typography remains unchanged. Verify web embedding licensing of the font before public deployment. The light theme is the primary theme; the existing dark theme remains optional.

## Content Studio

Open `/admin/content-studio`. The basic generator runs locally in the browser and never calls an AI provider. Drafts remain local to the browser. Once the Instagram account has granted `instagram_business_manage_insights`, load recent Reels to compare observed metrics. Missing metrics are shown as unavailable, not zero. The six-Reel sample and its cumulative metrics do not establish causal explanations for performance, and Meta may delay insights. Add any relevant context manually before generating.

For optional AI generation create a Gemini API key from Google AI Studio, keep billing disabled if you want only eligible free-tier usage, and add `CONTENT_STUDIO_GEMINI_KEY` and optionally `CONTENT_STUDIO_GEMINI_MODEL` to the server `.env`. Clear the configuration cache if enabled. Never expose the key to the browser. The user explicitly opts in to sending their chosen brief and contextual metrics to the provider for each generation; free-tier usage and privacy terms are subject to Google's policies. No live AI call has been verified without a real credential or outbound hosting access.
