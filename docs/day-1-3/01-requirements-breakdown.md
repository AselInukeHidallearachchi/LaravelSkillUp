# Day 1-3 Requirement Breakdown

## Goal
Finish planning and setup so development can move quickly from Day 4.

## Outputs Completed
- Laravel backend initialized
- Next.js frontend initialized
- Schema drafted and migrated for core entities
- Architecture split drafted into two service domains
- ERD created

## Functional Boundaries for Day 1-3
- Done:
  - Project skeletons
  - Base database design
  - Initial API routing entrypoint
  - Role seed data and demo users
- Not done yet:
  - JWT issue/refresh/revoke logic
  - Role-based middleware protection
  - Request CRUD endpoints
  - Approval transitions and audit APIs
  - Upload, notifications, queue workers, scheduler

## Core Entities Identified
- users
- roles
- role_user
- asset_categories
- asset_requests
- asset_request_attachments
- asset_request_status_logs

## Query Patterns Used for Index Planning
- Requests by `requester_id + status`
- Requests by `status + created_at`
- Requests by `asset_category_id + status`
- Requests by `priority + status`
- Logs by `asset_request_id + changed_at`
