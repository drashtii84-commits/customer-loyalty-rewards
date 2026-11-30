AI Development Log
Project: Factory Customer Loyalty Rewards System
Important before submission: This file is a project-specific draft based on the code and documentation in this repository. Keep only prompts and interactions that genuinely occurred during your development. Replace every [fill in ...] field with what actually happened. Do not claim that an AI suggested something, that you noticed a bug, or that a test passed unless you can explain and verify it yourself.

This project uses Core PHP, MySQL, PDO, HTML/CSS, JavaScript and a browser-based QR scanner. The main workflow is: an administrator creates products and unique QR codes; a customer registers/logs in, scans a code on a product box, receives points once, and can redeem a reward.
1. Key prompts and interactions
Add the date and the actual AI tool/model used if you remember it. The prompts below are tailored to this repository; edit them so they accurately represent the prompts you really sent.
Interaction 1 — Understanding the client requirements and planning

Prompt/interaction:
Help me plan a customer loyalty rewards system for a factory. Customers buy physical product boxes and earn points by scanning a QR code printed on the box. The factory owner needs an admin area to manage products, QR codes, rewards, customers and reports. I am using Core PHP, MySQL and XAMPP. Break the requirements into practical modules and identify security concerns.

AI suggestion: 

My decision: 
Interaction 2 — Database design

Prompt/interaction:
Design a MySQL database for a factory loyalty rewards application. Include admins, customers, products, unique QR codes, scan transactions, rewards, reward redemptions and a points transaction history. Define primary keys, foreign keys, unique constraints and useful statuses.

AI suggestion: 

My review/decision: 
Interaction 3 — Customer registration and login

Prompt/interaction:
Implement customer registration and login in Core PHP using PDO. Validate the submitted details, prevent duplicate email/mobile accounts, hash passwords securely, and use sessions to protect customer pages.

AI suggestion: [Summarise the actual suggestion.]

My review/decision: [Record what you checked in auth/customer_register.php, auth/customer_login.php and the database constraints.]
Interaction 4 — Generating unique QR codes for product boxes

Prompt/interaction:
Create an admin feature that generates a requested number of unique QR tokens for an active product. Store only a SHA-256 hash of each token in MySQL, and display printable QR labels containing the original token URL.

AI suggestion: [Summarise the actual suggestion.]

My review/decision: [Explain how you checked token generation, hashing, uniqueness and whether the printed URL uses the configured BASE_URL.]
Interaction 5 — Verifying a scanned QR code and awarding points
Date: [fill in actual date]

Prompt/interaction:
Implement the server-side QR verification flow. A logged-in customer submits a scanned token. Hash it, find and lock the matching QR row, reject unknown or already redeemed codes, and award the product's configured points only once. Update the QR status, customer balance and points ledger in one database transaction.

AI suggestion: [Summarise the actual suggestion.]

My review/decision: [Explain how you checked verify.php, transaction handling, row locking and the points ledger.]
Interaction 6 — Preventing fraud and code reuse

Prompt/interaction:
Review the QR redemption design for fraud and code reuse. Consider random token generation, storing token hashes, one-time redemption, simultaneous scans, inactive products/customers and scan history. Identify gaps and suggest improvements suitable for a Core PHP/MySQL project.

AI suggestion: [Summarise the actual suggestion.]

My review/decision: [Record which protections are present and any limitations you identified. Do not describe a protection as implemented unless it exists in the code.]
Interaction 7 — Reward redemption and customer points history

Prompt/interaction:
Implement customer reward redemption. Check the customer's points balance against the reward cost, prevent redemption when the balance is insufficient, create a unique coupon code, deduct the points and record the transaction consistently.

AI suggestion: [Summarise the actual suggestion.]

My review/decision: [Explain what you checked in customer/rewards.php and the related database tables.]
Interaction 8 — Admin dashboard, reports and testing

Prompt/interaction:
Help build an administrator dashboard for monitoring customers, products, generated/redeemed QR codes and points/reward activity. Review the reports and CSV export, then prepare a manual test plan for the complete customer and admin workflows.

AI suggestion: [Summarise the actual suggestion.]

My review/decision: [Explain what you checked in the admin pages and TESTING.md. Record actual test outcomes separately; do not mark unchecked tests as passed.]
2. AI mistakes identified and corrected
The assignment requires at least two examples of incorrect AI-generated suggestions. These must be genuine examples from your own AI-assisted development. The repository alone cannot prove what an AI originally suggested, so complete these entries from your chat history, notes or development experience. Do not use a hypothetical example as if it really happened.
Mistake 1 — [write a short title describing the actual incorrect AI suggestion]

Incorrect AI suggestion (quote or accurately summarise it):

[What did the AI get wrong? Include the relevant code or recommendation if useful.]

How I noticed:

[Explain the scenario, code review, manual test or requirement that exposed the problem.]

Correction made:

[Describe the exact code/configuration/documentation change. Include the file name.]

How I checked the correction:

[Describe the test you actually ran and its result. If not tested yet, say so.]

What I learned:

[One or two sentences about the technical lesson.]
Mistake 2 — [write a short title describing the actual incorrect AI suggestion]
Date: [fill in actual date]

Incorrect AI suggestion (quote or accurately summarise it):

[What did the AI get wrong?]

How I noticed:

[Explain how you identified the issue.]

Correction made:

[Describe the exact correction and the file(s) changed.]

How I checked the correction:

[Describe the test you actually ran and its result. If not tested yet, say so.]

What I learned:

[One or two sentences about the lesson.]
3. Final review and learning
Before submission, review the implementation and be prepared to explain:
- Why a QR code represents one physical product box.
- Why the QR token is generated randomly and only its SHA-256 hash is stored in the database.
- How the server rejects an unknown, redeemed or otherwise ineligible QR code.
- Why the QR row is locked and the redemption changes are committed in a database transaction.
- How the customer balance and points transaction history are updated.
- How the factory owner manages products, QR codes, rewards and customers, and views reports.
- What the system does not cover yet, including the limitations documented in README.md and ASSUMPTIONS.md.
Testing status: The repository's TESTING.md is a checklist, not evidence that the tests have passed. Run the tests on your own XAMPP installation and record the actual result for each relevant case before submission.
