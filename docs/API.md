# API Reference

All API endpoints return JSON in the format:
```json
{
  "success": true,
  "message": "Operation completed successfully",
  "data": {},
  "errors": []
}
```

## Endpoints
- `GET /api/services` — List active services.
- `GET /api/blogs?category=...` — List published blog posts.
- `POST /api/quotes` *(CSRF, Rate-Limit 10/min)* — Submit a quote request (`name`, `email`, `service`, `details`). Returns `201` or `422`.
- `POST /api/contact` *(CSRF, Rate-Limit 10/min)* — Submit a contact message (`name`, `email`, `subject`, `message`). Returns `201` or `422`.
- `POST /api/newsletter` *(CSRF, Rate-Limit 15/min)* — Subscribe email (`email`). Returns `200`/`201` or `422`.
- `POST /api/auth/login` *(CSRF, Rate-Limit 10/min)* — Authenticate user (`email`, `password`). Returns `200` with `redirect` or `401`.
