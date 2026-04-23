# Day 1-3 ERD (Initial)

```mermaid
erDiagram
    USERS ||--o{ ROLE_USER : has
    ROLES ||--o{ ROLE_USER : assigned_to
    USERS ||--o{ USERS : manages
    USERS ||--o{ ASSET_REQUESTS : creates
    USERS ||--o{ ASSET_REQUESTS : reviews
    ASSET_CATEGORIES ||--o{ ASSET_REQUESTS : groups
    ASSET_REQUESTS ||--o{ ASSET_REQUEST_ATTACHMENTS : has
    ASSET_REQUESTS ||--o{ ASSET_REQUEST_STATUS_LOGS : tracks
    USERS ||--o{ ASSET_REQUEST_ATTACHMENTS : uploads
    USERS ||--o{ ASSET_REQUEST_STATUS_LOGS : changes

    USERS {
      bigint id PK
      bigint manager_id FK
      string name
      string email
      string password
      datetime created_at
      datetime updated_at
    }

    ROLES {
      bigint id PK
      string name UK
      string description
      datetime created_at
      datetime updated_at
    }

    ROLE_USER {
      bigint role_id FK
      bigint user_id FK
      datetime created_at
      datetime updated_at
    }

    ASSET_CATEGORIES {
      bigint id PK
      string name
      string slug UK
      text description
      boolean is_active
      bigint created_by FK
      datetime created_at
      datetime updated_at
    }

    ASSET_REQUESTS {
      bigint id PK
      uuid public_id UK
      bigint requester_id FK
      bigint reviewer_id FK
      bigint asset_category_id FK
      string title
      text description
      enum priority
      int quantity
      date expected_date
      enum status
      datetime submitted_at
      datetime reviewed_at
      datetime fulfilled_at
      datetime cancelled_at
      datetime created_at
      datetime updated_at
    }

    ASSET_REQUEST_ATTACHMENTS {
      bigint id PK
      bigint asset_request_id FK
      bigint uploaded_by FK
      string disk
      string file_path
      string original_name
      string mime_type
      bigint file_size
      datetime created_at
      datetime updated_at
    }

    ASSET_REQUEST_STATUS_LOGS {
      bigint id PK
      bigint asset_request_id FK
      bigint changed_by FK
      enum from_status
      enum to_status
      text note
      datetime changed_at
      datetime created_at
      datetime updated_at
    }
```
