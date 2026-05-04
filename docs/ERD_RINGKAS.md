# ERD Ringkas AlumniTracker

## Diagram Relasi

```mermaid
erDiagram
    USERS {
        bigint id PK
        string name
        string email
        string role
    }

    MAHASISWA_PROFILES {
        bigint id PK
        bigint user_id FK
        string nim
    }

    ALUMNI_PROFILES {
        bigint id PK
        bigint user_id FK
        string expertise
    }

    MENTORING_SESSIONS {
        bigint id PK
        bigint mentor_id FK
        date tanggal
        time jam
    }

    BOOKINGS {
        bigint id PK
        bigint mahasiswa_id FK
        bigint session_id FK
        string status
    }

    FORUM_THREADS {
        bigint id PK
        bigint user_id FK
        string title
    }

    FORUM_COMMENTS {
        bigint id PK
        bigint thread_id FK
        bigint user_id FK
        text body
    }

    WEBINARS {
        bigint id PK
        bigint created_by FK
        string title
        datetime starts_at
    }

    WEBINAR_REGISTRATIONS {
        bigint id PK
        bigint webinar_id FK
        bigint user_id FK
        string status
    }

    JOBS {
        bigint id PK
        bigint alumni_id FK
        string title
        string company
    }

    JOB_APPLICATIONS {
        bigint id PK
        bigint job_id FK
        bigint user_id FK
        string status
    }

    RATINGS {
        bigint id PK
        bigint booking_id FK
        bigint mahasiswa_id FK
        bigint mentor_id FK
        tinyint score
    }

    CHATS {
        bigint id PK
        bigint sender_id FK
        bigint receiver_id FK
        text message
        boolean is_read
    }

    CHAT_MESSAGES {
        bigint id PK
        bigint chat_id FK
        bigint sender_id FK
        text body
    }

    NOTIFICATIONS {
        uuid id PK
        string notifiable_type
        bigint notifiable_id
        string type
    }

    CAREER_PATHS {
        bigint id PK
        bigint user_id FK
        string title
    }

    CAREER_STEPS {
        bigint id PK
        bigint career_path_id FK
        string title
        int step_order
    }

    USERS ||--o| MAHASISWA_PROFILES : has_one
    USERS ||--o| ALUMNI_PROFILES : has_one

    USERS ||--o{ MENTORING_SESSIONS : mentors
    USERS ||--o{ BOOKINGS : books
    MENTORING_SESSIONS ||--o{ BOOKINGS : has

    USERS ||--o{ FORUM_THREADS : creates
    USERS ||--o{ FORUM_COMMENTS : writes
    FORUM_THREADS ||--o{ FORUM_COMMENTS : has

    USERS ||--o{ WEBINARS : creates
    WEBINARS ||--o{ WEBINAR_REGISTRATIONS : has
    USERS ||--o{ WEBINAR_REGISTRATIONS : registers

    USERS ||--o{ JOBS : posts
    JOBS ||--o{ JOB_APPLICATIONS : has
    USERS ||--o{ JOB_APPLICATIONS : applies

    BOOKINGS ||--o| RATINGS : rated_by
    USERS ||--o{ RATINGS : gives_or_receives

    USERS ||--o{ CHATS : sends
    USERS ||--o{ CHATS : receives
    CHATS ||--o{ CHAT_MESSAGES : has
    USERS ||--o{ CHAT_MESSAGES : sends

    USERS ||--o{ CAREER_PATHS : owns
    CAREER_PATHS ||--o{ CAREER_STEPS : has
```

## Catatan Relasi Penting

- users -> mahasiswa_profiles: one-to-one
- users -> alumni_profiles: one-to-one
- alumni (users) -> mentoring_sessions: one-to-many melalui mentor_id
- mahasiswa (users) -> bookings: one-to-many melalui mahasiswa_id
- mentoring_sessions -> bookings: one-to-many melalui session_id
- forum_threads -> forum_comments: one-to-many
- webinars -> webinar_registrations: one-to-many
- jobs -> job_applications: one-to-many
- bookings -> ratings: one-to-one (booking_id unique)
- users -> chats: one-to-many sebagai sender (sender_id) dan receiver (receiver_id)
- chats -> chat_messages: one-to-many melalui chat_id
- career_paths -> career_steps: one-to-many
- notifications memakai relasi polymorphic (notifiable_type, notifiable_id)
