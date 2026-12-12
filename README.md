# Dara & Sreyneang — Wedding Invitation V28
Full Vercel-ready website. New V4 intro, compressed to 720 × 1280, original audio retained. Event: 9 January 2027, 4:00 PM (Cambodia time).

## Update existing GitHub project
1. Extract the ZIP. Copy the CONTENTS of wedding-invitation-fade into Documents/GitHub/DaraSreyneang. Replace existing files. Do not delete .git.
2. Delete obsolete guest.php and messages.php from the repository. They are not needed on Vercel.
3. In GitHub Desktop, commit all changes as Wedding Invitation V28 and push origin. Vercel redeploys the existing domain automatically.
4. Test https://darasreyneang.vercel.app/?guest=testing . Direct guest-name links work without a database.

## Public wishes and short guest codes
See READ-ME.txt and setup.sql in the outer ZIP folder. Do not upload guest lists or credentials to GitHub. Set the Supabase environment variables on Vercel and redeploy. The guestbook uses /api/messages and short guest-code lookup uses /api/guest. No database connection is supplied.
