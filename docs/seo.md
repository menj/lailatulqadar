# Keyword plan

Source: Semrush exports supplied on 25 September 2026: US "laylat al-qadr" all keywords (10,003 rows, 140,690 monthly searches), Malaysia "lailatulqadar" broad match (75 rows, 600), Indonesia "lailatulqadar" broad match (18 rows, 230). The full keyword-by-keyword assignment is in `lailatulqadar-keyword-map.xlsx`, delivered with 1.1.0.

## Targeted share

About 39 percent of the US volume (54,830 searches) is on topic and assigned to a page. The remaining 61 percent is not targeted, for these reasons:

| Reason | US volume |
|---|---|
| Other occasions (Eid al-Adha, Arafah, Dhul Hijjah, Hajj, qurbani, sadaqah, kaffarah) | 84,510 |
| Qadar as divine decree, a separate doctrine | 1,050 |
| Non-English queries (served by the Malay pages) | 100 |
| Media and quotes (images, drama, quotes) | 200 |

Targeting the off-topic clusters would dilute the site's topical focus on one night.

## Page targets (US volume)

| Page | Primary keyword | Assigned volume | Notes |
|---|---|---|---|
| Sūrat al-Qadr | surah qadr (5,400) | 14,810 | Largest cluster; Arabic, transliteration, translation, tafsir |
| Front page | laylatul qadr (4,400) | 10,010 | Head terms in every spelling |
| Last Ten Nights | last 10 days of ramadan (590) | 6,580 | Dated queries; refresh the year each season |
| What Is | what is laylatul qadr (590); qadr meaning (720) | 6,120 | Meaning, virtues, "better than a thousand months" |
| Duʿāʾ | qadr night dua (1,900); laylatul qadr dua (1,300) | 6,070 | Keyword difficulty 9 to 14: the easiest large win |
| When Is | when is laylatul qadr (1,000) | 5,930 | Odd nights, the 27th, "is tonight" queries |
| Prayer and Worship | laylat al qadr prayer (480) | 3,680 | "How to pray", qiyām al-layl |
| Signs | laylatul qadr signs (320) | 990 | Rain, moon, sunrise |
| FAQ | long-tail questions | 510 | Menstruation, time zones, duration |
| Hadith and Sources | laylatul qadr hadith (40) | 130 | Supports E-E-A-T more than traffic |
| Glossary | laylatul qadr glossary; the terms themselves (qadr meaning, itikaf, tarawih, witr) | not measured | Each term has its own anchor and DefinedTerm |

## Malay targets

| Page | Primary keyword | MY volume |
|---|---|---|
| Doa Lailatulqadar | doa lailatulqadar (210) | 230 |
| Amalan Malam Lailatulqadar | amalan lailatulqadar (170) | 170 |
| Halaman utama | lailatulqadar (110; Indonesia 210) | 130 |
| Surah al-Qadr | surah lailatulqadar (50) | 50 |
| Tanda-Tanda Lailatulqadar | tanda tanda lailatulqadar (20) | 20 |

The Malay pages follow DBP spelling, so they compete in Indonesia on the shared spelling "lailatulqadar" only.

## Rules

- Title tags always read `<page title, keyword or description> | Lailatulqadar`, in both languages, and stay under 60 characters (59 at most) with the site name. The page part in `inc/data/pages.json` and in the Search appearance box is therefore 43 characters at most, counting `[lq_ramadan]` as its four-digit year; the theme adds " | Lailatulqadar" (`lq_compose_title()`), and on views with no title tag of its own (posts, search, archives, not found) builds the same form and cuts a long page part at a word. Meta descriptions: 130 characters at most, ending with a call to action (house rule, stricter than the template's 140).
- Progress, content briefs and deadlines are tracked in `lailatulqadar.guide - SEO Work Progress (2026).xlsx`.
- One H1 per page, carrying the page's primary keyword in the house spelling.
- Dated pages (When Is, Last Ten Nights) take their year from `[lq_ramadan]`, so titles, descriptions and body roll over automatically the day after Eid.
- Recheck volumes with a fresh export in December 2026, before the season.
