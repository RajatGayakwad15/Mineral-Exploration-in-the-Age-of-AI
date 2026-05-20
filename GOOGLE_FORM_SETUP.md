# Connecting the Registration Form to Google

The PHP site posts directly into a Google Form (responses appear in the linked Google Sheet).

## 1. Create the Google Form

Add these questions (all **Short answer**):

1. Full name  
2. Email  
3. Country code  
4. Phone number  
5. Expertise  
6. Designation  

## 2. Get pre-filled entry IDs

1. In the form editor, open the three-dot menu → **Get pre-filled link**.  
2. Fill each field with a test value, then click **Get link**.  
3. In the URL, copy each `entry.NNNNNNNNN` value.

Example fragment:

```
...&entry.111111111=Test+Name&entry.222222222=test@email.com&...
```

## 3. Get the form action URL

From the form edit URL:

```
https://docs.google.com/forms/d/e/FORM_ID_HERE/edit
```

Your submit URL is:

```
https://docs.google.com/forms/d/e/FORM_ID_HERE/formResponse
```

## 4. Configure `.env`

Copy `.env.example` to `.env` and set:

```env
GOOGLE_FORM_ACTION=https://docs.google.com/forms/d/e/YOUR_FORM_ID/formResponse
GOOGLE_FORM_ENTRY_NAME=entry.XXXXXXXXX
GOOGLE_FORM_ENTRY_EMAIL=entry.XXXXXXXXX
GOOGLE_FORM_ENTRY_COUNTRY_CODE=entry.XXXXXXXXX
GOOGLE_FORM_ENTRY_PHONE=entry.XXXXXXXXX
GOOGLE_FORM_ENTRY_EXPERTISE=entry.XXXXXXXXX
GOOGLE_FORM_ENTRY_DESIGNATION=entry.XXXXXXXXX
```

Match each variable to the question order in your Google Form.

## 5. Test

1. Run the site: `php -S localhost:8080 -t public`  
2. Submit a test registration.  
3. Open the form → **Responses** (or linked Sheet) and confirm the row appears.

No PHP server-side handler is required; the browser submits to Google via a hidden iframe.
