# ISE311 · Team 6 · Mavi Jeans
**Start here.** Ismayil takes the first turn, then Yunus, Hakkı Emre and Tolga. Each turn ends with a working feature, its data, and an update to [the same Word report](report/Project_Report.docx). Send the next person the merged commit link and one test they can repeat.

The brief gives 15–16 December 2026 as the presentation window. The time boxes below are proposed team targets in Türkiye time. Finish on 14 December so either presentation day works. The website code is 70% of the project grade, the report 20%, and the website presentation 10%.

## 1. Start the repository · Ismayil · 10 minutes
1. Create a **private** GitHub repository called `ise311-team6-mavi`. Start with an empty repository. Invite the other three members as collaborators.
2. In GitHub Desktop, clone it, open its local folder, and copy **the contents of this starter** into the folder. Commit as `Add Team 6 roadmap and working report` and publish/push. Team members clone that same repository once.
3. Everyone uses `main` to receive finished work. Only the current owner edits the Word report. Each owner fetches and pulls `main` before creating the branch shown below. Add unrelated preparation to local notes until your turn.
4. Put site files at the repository root using the filenames in the brief. Put CSS, JavaScript and local images under `assets/`. Use local PHP and MySQL for the demo. GitHub stores the code and handoffs.

## 2. Four turns

### 1 · Ismayil Baymiradov → Yunus Kanat
**Target:** Sat 12 Dec evening, 2–3 hours. **Branch:** `01-login-db`. **Input:** starter, Team 6 brief.
- Build `Config.php` and `Index.php`. Create the welcome page, a page image, shared menu/back controls, shared CSS, and login against an existing database user. Start the PHP session and document the session fields. For the welcome page reached directly, provide a safe return to the welcome state.
- Own the schema and seed convention. In `db/schema.sql` define users, products, product images and product sizes using [the agreed fields](HANDOFF.md). In `db/seed.sql` supply one demo user and **two fully populated jeans** with local images and sizes. Record which two IDs you used. Give Yunus a repeatable import order and one clean-database run.
- Add `SETUP.md` with actual software versions, database name, config steps, SQL import order, launch command/URL and classroom demo login. Keep personal database passwords in ignored local config. Add a local config example if needed.
- **Write the report:** cover/contact details you know, §1, §3 environment/architecture/login, Appendix B ER diagram and schema, Appendix A login screenshot, and your test rows. Add your handoff time to §4.
- **Pass when:** Yunus can import a fresh database and sign in with the demo account, a wrong password fails, and both sample products have working images.

### 2 · Yunus Kanat → Hakkı Emre Şamlıoğlu
**Target:** Sun 13 Dec morning, 3–4 hours. **Branch:** `02-catalogue`. **Input:** working login, schema, two products, local setup.
- Build `Products.php`. Complete **30 distinct jeans in total**, including the two already seeded. Save product information, price, fit, colour, sizes and local image paths in MySQL. Store image files in `assets/images/`. Supply at least two distinct views per product so Hakkı Emre can build the gallery without collecting data. Record actual image/product sources in `data/sources.csv`.
- Display the list from the database. Add text search and two independent filters, **fit** and **colour**. Support combining the filters, clearing them, and an empty result. Each card links to `Shopping.php?id=<product_id>`. Keep the selected search/filter values for the return trip.
- **Write the report:** §2 background and sources, §3 catalogue method, §4 catalogue results, Appendix A catalogue evidence, Appendix B representative queries and your test rows. Add APA references as you use them.
- **Pass when:** a clean import produces exactly 30 distinct IDs and 30 cards. Send Hakkı Emre one real search term, two filter values with a known matching ID, that product’s sizes, two working image paths and its displayed price.

### 3 · Hakkı Emre Şamlıoğlu → Tolga Karabulut
**Target:** Sun 13 Dec afternoon/evening, 2–3 hours. **Branch:** `03-detail-basket`. **Input:** catalogue, 30 products and a known product URL with images and sizes.
- Build `Shopping.php`. Load the selected product by ID and display its description, price, fit, colour, available sizes and multiple images. Add plain JavaScript for thumbnail selection and use the shared menu/back controls.
- Process Add to Basket in PHP. Validate the product and size, use the shared session format, and keep different sizes on separate lines. Adding the same product and size again increases its quantity. Redirect after a successful POST so refreshing the page does not repeat it.
- **Write the report:** §3 detail and basket method, §4 detail results, Appendix A detail/gallery screenshot, Appendix C class diagram, and your test rows. The diagram should show Product, ProductImage, ProductSize and BasketLine with their associations. Label it as a domain model if the PHP is procedural.
- **Pass when:** two adds of one size give quantity 2, another size gives a separate line, and an invalid ID displays a recoverable message. Give Tolga exact IDs, sizes, prices and steps to recreate the basket in his own browser. Sessions belong to the browser that created them.

### 4 · Tolga Karabulut → whole team
**Target:** Mon 14 Dec morning/afternoon, 3 hours. **Branch:** `04-summary-release`. **Input:** reproducible basket, all earlier code, seed, evidence and partly completed report.
- Build `Summary.php`. Read the shared basket, look up prices in MySQL, show image, product, size, quantity, unit price and line subtotal. Implement +1, −1 and Delete for each line. Recalculate the grand total after each action. At quantity 1, −1 removes the line. Show an empty-basket message and a catalogue link.
- Run the entire customer journey from a fresh clone and empty database. Update [the requirement checklist](qa/requirements.csv) and [test log](qa/test-log.csv) from actual observations. For a failed test, record the failure and owner, get the fix, then record the retest.
- **Write the report:** §3 total calculation, §4 management/prototype/testing/limitations, §5–6, abstract, Appendix A summary screenshot and Appendix D consolidated test log. Verify contact details, APA references and appendices. Export the completed report to PDF beside the Word file.
- **Pass when:** the fresh setup works, every required action is demonstrated, the totals agree with hand calculations and the report matches the final code. Send the final commit link, report and demo instructions to all four people.

## 3. Close every turn · about 10 minutes
1. On your branch, run the checks in your section. Enter **actual** results in `qa/test-log.csv`, mark supported requirements in `qa/requirements.csv`, and save screenshots under `report/evidence/`.
2. Open the latest `report/Project_Report.docx`, fill your paragraphs, insert screenshots with short captions, record the actual handoff time and save. Commit the Word file with code, SQL, local assets and evidence.
3. Push, open a pull request into `main`, and paste the [handoff message](HANDOFF.md#message-to-send). Ask the receiver to try the stated check. Merge once it works. The receiver pulls updated `main` before starting their branch. If it fails, the outgoing owner fixes the same branch and repeats the check.
4. The outgoing owner sends the link to the merged commit. For the next handoff, there is no need to exchange database dumps or copy a running browser session. The committed SQL recreates the data.

## 4. Save time while waiting
Yunus can collect the 30 listings and image sources as soon as the fields are agreed. Hakkı Emre can sketch the detail layout and basket cases. Tolga can prepare expected totals and rehearse the test sequence. Only the active owner changes the shared report. If a turn slips, protect the four shopping screens, the database, and one full rehearsal before adding cosmetic details.

## 5. Rehearse on 14 Dec evening · 20–30 minutes together
| Speaker | What to show on the running site | Code to open if asked |
|---|---|---|
| Ismayil | Sign in with the seeded demo account. | Config.php connection, Index.php login, db/schema.sql |
| Yunus | Show 30 jeans, search, combine fit and colour, open the known match. | Products.php filter query, db/seed.sql |
| Hakkı Emre | Switch images, select a size, add the item twice. | Shopping.php ID lookup and session update |
| Tolga | Increase, decrease, delete and show the recalculated total. | Summary.php update and total calculation, final test log |

**Source:** ISE311 26–27 Fall term project brief, pp. 3–5 (grading and website), 6–7 (report), 13 (Team 6). Assigned references: [Mavi home](https://www.mavi.com/) and [Mavi jeans](https://www.mavi.com/tum-urunler/jean/c/0).
