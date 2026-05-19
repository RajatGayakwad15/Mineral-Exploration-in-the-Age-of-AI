# Connecting the Registration Form to Google

The site form posts directly into a Google Form (which auto-saves to its linked
Google Sheet). One-time setup:

1. Create a Google Form with these questions, all "Short answer":
   - Full name
   - Email
   - Country
   - Phone
   - Organization
   - Job title
2. Click the three-dot menu → **Get pre-filled link**. Fill each field with the
   field name, then **Get link**.
3. In the generated link, each field looks like `entry.123456789=Full+name`.
   Copy each `entry.NNNNNNN` number.
4. Open `src/data/seminar.ts` and replace, in the `googleForm` object:
   - `action`: `https://docs.google.com/forms/d/e/<YOUR_FORM_ID>/formResponse`
     (form ID is in the form's edit URL between `/d/e/` and `/viewform`)
   - each `entry.PLACEHOLDER_*` with the real `entry.NNNNNNN` value
5. Rebuild/redeploy. Submit a test registration and confirm a row appears in the
   Google Form's **Responses → Sheet**.

No server is required; submission uses a hidden iframe so the page does not
navigate away.
