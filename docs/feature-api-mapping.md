# Feature → API → Database Mapping

This document maps frontend features to API endpoints and database models/tables.

- Authentication
  - Frontend: `LoginPage`, `RegisterPage`
  - API: `POST /api/login`, `POST /api/register` (use Sanctum / existing Auth controllers)
  - DB: `users` table

- Mentors (Alumni Profiles)
  - Frontend: `MentorsPage`, mentor profile dialogs
  - API: `GET /api/mentors`, `GET /api/mentors/{id}` (public)
  - DB: `alumni_profiles` (model `AlumniProfile`)

- Jobs
  - Frontend: `JobsPage` (list, post job modal)
  - API: `GET /api/jobs` (public), `POST /api/jobs` (auth alumni), `PUT /api/jobs/{id}`, `DELETE /api/jobs/{id}`
  - DB: `jobs` (model `Job`)

- Webinars
  - Frontend: `WebinarsPage`, mentor webinars
  - API: `GET /api/webinars`, `POST /api/webinars` (auth alumni/admin), `DELETE /api/webinars/{id}`
  - DB: `webinars`, `webinar_registrations`

- Career Paths
  - Frontend: `CareerPathsPage`, career timeline
  - API: `GET /api/career-paths`, `POST /api/career-paths` (auth alumni)
  - DB: `career_paths`, `career_steps`

- Forum
  - Frontend: `ForumPage` (threads, posts)
  - API: `GET /api/forum-threads`, `POST /api/forum-threads` (auth), `POST /api/forum-threads/{id}/comments`
  - DB: `forum_threads`, `forum_comments`

Notes:
- Write actions are protected by `auth:sanctum` and should be further restricted by role middleware where appropriate.
- Existing models and migrations are present in the project; API routes here provide JSON endpoints for the SPA frontend.
