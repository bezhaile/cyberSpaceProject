# How the Cyberspace Data Protection Lab works

The lab uses **50 fictional customers and 100 linked transfers**. The seed command creates a separate SQLite file with three tables: customers, a token vault, and transfers. Laravel handles sign-in through its regular login page and reads the demo database in read-only mode. The lab runs locally and must be enabled in the app configuration.

| Feature | What the code does | What to show |
| --- | --- | --- |
| **Masking** | Replaces characters when displaying a selected customer field. Full masking hides every character. Partial masking keeps a few characters based on the field, such as the last four of an account ID. The stored value stays intact. | Select an account as instructor and compare `LAB-ACCOUNT-0001`, `************0001`, and the fully masked view. A viewer gets the fully masked preview. |
| **Obfuscation** | Applies ROT13, which shifts letters 13 places through the alphabet and leaves digits and spaces in place. Applying it twice restores the original. | Show `Demo Customer 1` becoming `Qrzb Phfgbzre 1`. Anyone who knows the rule can reverse it, so it offers no confidentiality. |
| **Anonymization** | Groups transfers by month, currency, and amount band. It publishes group counts and suppresses groups below the selected minimum. The published groups omit customer identifiers and exact transfer dates and amounts. | Increase the minimum group size to see small groups disappear, then widen the bands to see more transfers grouped together. The threshold reduces exposure from small groups, but the demo does not prove that re-identification is impossible. |
| **Tokenization** | Generates one random 32-byte token per account, displays it as 64 hexadecimal characters, and stores the token-to-account mapping in the vault. Both transfers for an account use the same token, so they remain linkable. | Select a token to see its two transfers. Sign in as instructor to resolve it to the original account ID. Viewers can see linked transfers, and only instructors can resolve the mapping. |

For setup and instructor credentials, see [README.md](README.md). The implementation is in [app/Academic/DataProtection](app/Academic/DataProtection).
