# SpellMaster

SpellMaster is a mobile-first spelling bee practice app built with Laravel, Livewire, Alpine.js, and Filament.

## Stack

- PHP 8.3+
- Laravel 13
- Livewire 4
- Filament 5
- MySQL 8
- Tailwind CSS 4
- Edge TTS for generated word audio

## Main Features

- Student onboarding without login
- Practice and exam modes
- Audio playback for each word
- Speech-to-text spelling with keyboard fallback
- Session scoring and summaries
- Admin word bank, categories, import, and audio generation
- Admin analytics, session logs, CSV export, and maintenance tools

## Local Setup

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run build
php artisan storage:link
php artisan serve
```

## Admin Guide

### Add a word

1. Open `/admin`.
2. Go to `Word Bank > Words`.
3. Click `New Word`.
4. Fill in the word, difficulty, category, definition, and optional example sentence.
5. Save the record or use `Generate Audio` directly from the form.

### Generate audio

- From the word form: click `Generate Audio`.
- From the words table: use `Generate Audio` or `Generate Audio (Selected)`.
- Generated audio is published automatically when successful.

### Import words

1. Open `Word Bank > Words`.
2. Click `Import CSV`.
3. Upload the file using the existing import template format.
4. Wait for the import result notification.

### Review usage data

- `Analytics > Session Logs` shows session history.
- `Analytics > Session Logs > Maintenance` shows retention and pruning tools.
- Dashboard widgets show sessions, category score trends, and frequently missed words.

## Operations Notes

- Public audio is served through `/audio/words/{word}` with cache headers for faster repeat playback.
- TTS generation is rate-limited to reduce admin spam and accidental overuse.
- Important runtime errors are written to `storage/logs/spellmaster-*.log`.
- Session log pruning is available through the maintenance page and scheduled command.

## Useful Commands

```bash
php artisan tts:test
php artisan session-logs:prune --dry-run
php artisan optimize:clear
php artisan view:cache
php artisan test
```
