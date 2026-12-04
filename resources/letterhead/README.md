Official letterhead. All official documents (PDFs, on-screen documents, emails) must use the shared letterhead layout built from this file.

Source file: `source/KIT_Template.dotx` (Word template; a zip of Office Open XML).

Word applies the **default** header and footer. `word/document.xml` has no `w:titlePg`, and `word/settings.xml` has no `evenAndOddHeaders`, so the first-page and even-page parts are not used.

| Part | File | What it contains |
| --- | --- | --- |
| Default header (`headerReference` type `default`, rId7) | `word/header2.xml` | The letterhead. `image1.png` is the logo plus the right-hand company block and the green bar. `image2.jpg` is the faint zebra watermark behind the page. |
| First header (type `first`, rId10) | `word/header3.xml` | Empty. Not applied. |
| Even header (type `even`, rId6) | `word/header1.xml` | Empty. Not applied. |
| Default footer (type `default`, rId9) | `word/footer2.xml` | Company details, 10pt, green top rule. |
| First footer (type `first`, rId11) | `word/footer3.xml` | Empty. Not applied. |
| Even footer (type `even`, rId8) | `word/footer1.xml` | Empty. Not applied. |

Page (`w:sectPr`): A4 `w:pgSz` 11906 × 16838 twips. Margins `w:pgMar` top, right, bottom and left **1440 twips** (72pt, 1 inch). Header distance 1701 twips. Footer distance 708 twips.

Header artwork text (baked into `image1.png`, right-aligned):

```
KAYISE IT
Office 2, Second Floor, Nelbro Building,
39B Brown Street, Nelspruit,
1200
VAT: 9321663180
```

The green bar under that artwork measures about `#59BB55`. The footer rule in `footer2.xml` is `w:color="00B050"`, 3pt (`w:sz="24"`).

Footer text from `word/footer2.xml` (10pt; labels and the legal name are bold):

```
KAYISE IT (Pty) Limited
39B Brown Street, Nelspruit , South Africa, 1200
Telephone: +27 87 702 2625   www.kayiseit.com
Reg No. 2015/184122/07
Directors: Thando Hlophe
VAT: 9321663180
```

The template has no email address. Company email in `config/company.php` is the address already published with this telephone number.

## Type

`word/styles.xml` document defaults (`docDefaults`) set the body to the minor theme font at **12pt** (`w:sz` 24), paragraph spacing after 8pt (`w:after` 160) and line spacing 278/240. `word/theme/theme1.xml` names that font **Aptos**. The footer does not set its own font, so it is Aptos at 10pt (`w:sz` 20).

Official PDFs embed Aptos (regular, bold, italic, bold italic) from `resources/fonts/aptos/`. Those files are the Office theme faces, used only so documents can embed a subset. On-screen documents load the same files. Emails name Aptos first, then Calibri and Arial, because most mail clients cannot download a custom font. The public website stays on its own type.

Images copied from the template: `public/images/letterhead/kayise-logo.png` (zebra and “KAYISE IT” only) and `public/images/letterhead/kayise-watermark.png`.
