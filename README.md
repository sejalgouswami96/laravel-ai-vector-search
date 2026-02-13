# Test Project

Laravel app with category import (Excel), Hugging Face vector embeddings, and semantic search.

## Requirements

- PHP 8.2+
- Composer
- MySQL / SQLite / PostgreSQL (as per Laravel `.env`)

## Setup

### 1. Install dependencies

```bash
composer install
```

### 2. Environment

Copy env and generate key:

```bash
cp .env.example .env
php artisan key:generate
```

Configure database in `.env` (e.g. `DB_CONNECTION`, `DB_DATABASE`, etc.).

### 3. Hugging Face (for vector search)

Add to `.env`:

```env
HF_API_KEY=your_huggingface_token
```

Optional (default model is used if omitted):

```env
HF_EMBEDDING_MODEL=sentence-transformers/all-MiniLM-L6-v2
```

Get a free token at [Hugging Face → Settings → Access Tokens](https://huggingface.co/settings/tokens) (no billing).

### 4. Run migrations

```bash
php artisan migrate
```

### 5. Import categories

Place the Excel file in the `public` folder:

- **File name:** `Lynx_Keyword_Enhanced_Services.xlsx`
- **Path:** `public/Lynx_Keyword_Enhanced_Services.xlsx`

Then run:

```bash
php artisan import:categories
```

Expected columns: **Main Category**, **Sub Category**, **Service**, **Keywords**.

### 6. Generate embeddings (vector search)

After import, generate and store embeddings (uses Hugging Face):

```bash
php artisan embed:categories
```

Run this again whenever you add new categories that don’t have embeddings yet.

### 7. Run the app

```bash
php artisan serve
```

- Home: http://127.0.0.1:8000  
- Search: http://127.0.0.1:8000/search  

## What to run (summary)

| Step | Command |
|------|--------|
| Install | `composer install` |
| Env & key | `cp .env.example .env` then `php artisan key:generate` |
| Database | Set DB_* in `.env`, then `php artisan migrate` |
| API key | Add `HF_API_KEY=...` to `.env` |
| Import data | Put `Lynx_Keyword_Enhanced_Services.xlsx` in `public/`, then `php artisan import:categories` |
| Embeddings | `php artisan embed:categories` |
| Start server | `php artisan serve` |

## Search

- **URL:** `/search`
- **Vector search:** If `HF_API_KEY` is set and categories have embeddings, search uses semantic (vector) similarity and shows a similarity score.
- **Fallback:** If embeddings are missing, search falls back to keyword (LIKE) matching.
