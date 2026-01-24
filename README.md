# WHMCS Custom API Endpoints

Minimal **custom API endpoints for WHMCS**, built for **custom client panels** and **mobile app backends**.

## Files

* **`client-notifications.php`** — Unified client notification timeline (emails, tickets, invoices)
* **`createcpanelurl.php`** — Standalone cPanel SSO URL generator
* **`getproductsgroups.php`** — List visible product groups

## Notes

* No `/includes/api.php`
* Uses `init.php`
* JSON only

Built for headless WHMCS usage.

**Compatibility:** WHMCS 8.0+
