# Testing checklist
No test results are claimed by this package. Execute and record actual outcomes on your XAMPP installation.

- [ ] Customer registration with valid details
- [ ] Duplicate email and mobile rejection
- [ ] Invalid email and mismatched passwords
- [ ] Customer login/logout and inactive account
- [ ] Admin login and protected admin routes
- [ ] Product create/edit/deactivate
- [ ] Generate unique QR tokens for multiple boxes
- [ ] Print QR labels and confirm they resolve to configured BASE_URL
- [ ] Mobile camera permission and rear-camera scanning over HTTPS
- [ ] Valid QR awards the configured points once
- [ ] Second scan of same QR awards no points
- [ ] Two near-simultaneous redemption attempts: only one succeeds
- [ ] Insufficient reward balance is rejected
- [ ] Reward redemption deducts points and issues unique coupon
- [ ] Reports and CSV export match database records
- [ ] SQL injection, CSRF and output-escaping checks
