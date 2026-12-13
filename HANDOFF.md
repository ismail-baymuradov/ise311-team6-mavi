# Data and handoff agreement
Agree these names before coding so later pages can use earlier work directly. These are team implementation choices. If a name changes, update this file, the SQL and every affected page in the same handoff.

| Item | Agreed format |
|---|---|
| Database connection | Config.php starts/resumes the session and exposes a PDO connection named `$pdo`. Include it before any HTML. Setup uses local MySQL. |
| Existing user | users(id, email, password_hash). Put a hash for a classroom-only account in the seed. Use password_verify at login. |
| One catalogue product | products(id, name, description, price, fit, color). One row per colour/style listing. Price in TRY, stored as DECIMAL(10,2). |
| Images | product_images(product_id, image_path, sort_order). Sort order 1 is the cover. Use repo-relative paths and commit the actual files. |
| Sizes | product_sizes(product_id, size). Unique pair. Send size values as strings exactly as stored. |
| Login session | `$_SESSION['user_id']` contains the signed-in user's DB id. Pages that require login return unauthenticated users to Index.php. |
| Catalogue → details | `Shopping.php?id=17` illustrates the format. Store the most recent catalogue search/filters in the session so Back can restore the list. |
| Basket write → read | `$_SESSION['basket'][product_id][size] = quantity`. Example: product 17, size 32, quantity 2. Read keys consistently even when PHP treats numeric sizes as integers. |
| Basket changes | POST product_id, size and action. Summary actions: increment, decrement, delete. Price always comes from the database. Calculate monetary totals using integer kuruş or decimal arithmetic. |
| Menu and back | Shared menu for home, catalogue and basket. Details return to the prior list, and summary returns to the last valid in-app detail/list page. Provide safe defaults for direct visits. Config.php is an include. |
| Portable setup | Commit schema, seed and all required local asset files. Record installation and import in SETUP.md using exact paths. |

## Message to send
Copy this into the pull request, then send the merged commit link to the next owner.

> **From / to:** [names]  
> **Branch / PR / merged commit:** [link]  
> **New files and updated SQL or image paths:** [paths]  
> **Start or reset locally:** [exact setup/import/launch steps, or unchanged SETUP.md section]  
> **Reproduce my result:** [starting page → action → expected screen/value]  
> **Inputs for your page:** [actual product ID, size, search criteria, price or session shape]  
> **Report updated:** [sections, appendix, screenshot path and test IDs]  
> **Open issue:** [what remains, owner, or none]  
> **Your first task:** [one sentence]  
