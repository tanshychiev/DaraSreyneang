# Wedding invitation — V21
Deploy the entire wedding-invitation-fade folder to PHP 8+ hosting, or open index.html for local preview.
- Same V20 invitation, album, original video audio, navigation and fonts.
- The message page now has two separate boxes: a compact submission form and an independently scrollable public guestbook beneath it. All saved public wishes are listed, newest first.
- Local file previews save wishes in that browser only; they are not shared or automatically uploaded.
- On the server, GET messages.php returns public wishes and POST saves a new public wish. Configure WEDDING_WISH_DIR to a writable directory outside the public document root. The default is wedding-private in the parent of the document root. Keep that directory private and persistent. Previously private wishes.jsonl is not exposed or migrated.
- Visitors are told their name and wish will be visible to others before submitting.
- ?guest=Name personalizes the invitation. Event settings are in config.js.

V25: Short links: ?c=XXXXXXXX. Export the workbook Guest export sheet as CSV UTF-8 named guests.csv and place it in the private wedding-private directory outside the web root (or WEDDING_WISH_DIR). Keep codes fixed. The guest.php endpoint looks up a single code. Do not publish the CSV. Set the actual hosted URL in workbook B2. The countdown/calendar start is now 4 PM; original artwork/video is unchanged.
