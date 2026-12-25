# Shopify App Security Update: Patch ID Token Validation and Redeploy Your App

| Field | Value |
|---|---|
| URL slug | `shopify-app-security-update-id-token-validation` |
| SEO title | Shopify App Security Update: Patch ID Token Validation Now |
| Meta description | Shopify patched its app libraries to tighten ID token validation. Who is affected, patched versions, the iss and dest checks, and what merchants should do. |
| Category | E-Commerce |
| Tags | Shopify, Shopify apps, App security, Shopify developers |
| Excerpt | Shopify has patched its app libraries so session (ID) tokens are only accepted for the context your backend expects. Here is who is affected, what to update, and what merchants should ask their app vendors. |
| Featured image | shopify-app-security-update.jpg (1200×675). Alt text: Shopify App Security Update: Patch ID Token Validation and Redeploy Your App |

---

On 7 December 2026, Shopify released security fixes for its app libraries that tighten how they validate **ID tokens** (also called session tokens). If you build, maintain or rely on Shopify apps, especially apps with checkout or customer account extensions, this update needs your attention now. Shopify recommends updating and redeploying as soon as possible.

## What changed, in plain English

When an embedded app runs inside the Shopify admin, Shopify gives it a signed ID token that tells the app’s backend which store and which context the request comes from. Apps with checkout or customer account UI extensions also receive signed tokens, but for a different context: the shopper’s session.

The affected library versions checked that a token was **signed and not expired**, but did not fully check that it was **issued for the Admin context** the backend expected. Under certain conditions, a valid token from another surface, such as checkout, could therefore be accepted as an authenticated Admin session. The fix makes the libraries accept a token only when it was issued for the expected Admin context.

Shopify’s own admin, checkout and payments were not compromised. The risk sits in individual apps: whatever an affected app’s backend can do with its access to a store.

## Who should act?

According to Shopify, public and custom apps may be affected when **all three** of these apply:

- The app is **embedded** and authenticates requests with ID tokens.

- It uses **offline access tokens**.

- It has a **checkout UI extension or customer account UI extension** active on a store.

Shopify also advises that if you use an affected library, or validate Shopify Admin ID tokens with your own code, you should update and redeploy **even if you have neither extension today**. Extensions get added later; the safe fix should already be in place.

## Patched library versions

Shopify says it patched seven app libraries. Its published GitHub security advisories (rated High, CVSS 7.4) list these JavaScript packages:

- `@shopify/shopify-api`: affected up to 15.1.3, fixed in **15.1.4**

- `@shopify/shopify-app-express`: affected up to 8.0.7, fixed in **8.0.8**

- `@shopify/shopify-app-remix` (POS routes): affected 3.7.0 to 6.0.7, fixed in **6.0.8**

- `@shopify/shopify-app-react-router` (POS routes): affected up to 4.0.5, fixed in **4.0.6**

Always confirm the current list and versions in Shopify’s official security advisory before you upgrade.

## What developers should do today

1. **Upgrade** to the patched version of your library, or any later stable release.

2. **Check your lockfile** (`package-lock.json`, `yarn.lock` or `pnpm-lock.yaml`) to confirm the patched version is actually resolved, including where the library is an **indirect dependency**. Running `npm ls @shopify/shopify-api` shows every resolved copy.

3. **Redeploy your app backend.** Updating the code does nothing until the new build is live.

4. **Review your logs** for admin routes that received requests carrying non-admin tokens.

### If you maintain your own token verifier

Custom backends in Ruby, Python, PHP or any other stack need the same protection. Shopify’s ID token documentation lists the claims to check. At a minimum:

- Verify the **JWT signature** with your app secret.

- Check the **audience** (`aud`) matches your app’s client ID.

- Check the **time claims** (`exp`, `nbf`).

- For Admin-only requests, require the exact **issuer** (`iss`) and **store destination** (`dest`) specified in Shopify’s docs. Per Shopify’s advisory workaround, `dest` should be the bare `https` store origin (no path, query or port) and `iss` should equal that origin followed by `/admin`. Otherwise, return `401 Unauthorized`.

## What Shopify merchants should do

You cannot see inside an app’s backend, but you can find out which apps are in scope and ask the right questions:

1. **List your checkout and customer account apps.** In your Shopify admin, open the checkout and customer accounts editors and note every app block on checkout, thank you, order status and customer account pages. Add any POS apps.

2. **Ask each vendor** whether their app was affected, whether they have updated to the patched libraries and redeployed, and whether their logs show any misuse.

3. **Prioritise custom apps.** Apps built for you by an agency or freelancer are the easiest to forget, because nobody is watching their dependencies.

4. **Remove apps you no longer use**, especially ones that still add blocks to checkout.

## How EvoloTech can help

Our [Shopify development team](/shopify-development-agency/) builds and maintains custom Shopify apps, checkout extensions and integrations. If you are unsure whether your app or store is affected, we can review your app’s dependencies and token validation, apply the patch, redeploy and verify your checkout, usually within one working day. [Request a free Shopify app security check](/contact-us/?service=Shopify%20Development).

Sources: [Shopify’s security advisories and patched versions](https://github.com/Shopify/shopify-app-js/security/advisories) and [Shopify’s developer documentation on ID token claims](https://shopify.dev/docs/apps/build/authentication-authorization/id-tokens).

## Frequently asked questions

**What is the Shopify ID token validation update?**

Shopify patched its app libraries so they only accept an ID (session) token when it was issued for the context the backend expects, such as the Shopify admin. Earlier versions could accept a valid token from another surface, like checkout, as an admin session under certain conditions.

**Is my Shopify app affected?**

Shopify says apps may be affected when they are embedded and authenticate with ID tokens, use offline access tokens, and have a checkout or customer account UI extension active on a store. If you use an affected library or validate Admin ID tokens yourself, update and redeploy anyway.

**Was Shopify itself hacked?**

No. The issue was in how some apps verified requests using Shopify’s app libraries. Shopify’s own admin, checkout and payments were not affected.

**What should a merchant do if they are not a developer?**

List the apps that add blocks to your checkout or customer accounts, ask each vendor whether they have updated and redeployed, and get custom apps checked by whoever built them.

