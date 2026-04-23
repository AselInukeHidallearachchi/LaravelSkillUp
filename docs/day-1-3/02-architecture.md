# Day 1-3 Architecture Decisions

## Architecture Style
Modular monolith with clear service boundaries inside Laravel.

This keeps operational complexity low while still separating responsibilities.

## Service Split (Planned)
1. Auth Service Domain
- Login / logout / refresh token
- JWT issuance and verification
- User identity and role resolution

2. Asset Request Service Domain
- Asset request lifecycle
- Approval transitions
- Attachment metadata
- Status history logging

## Backend Layers
- HTTP Layer: routes, controllers, form requests
- Domain Services: business rules and workflows
- Data Layer: Eloquent models, migrations, relations
- Infrastructure: queues, mail, scheduler, storage adapters

## Frontend Layers
- Route layer (App Router)
- Feature modules by page/domain
- Client state for auth/session and list filters (Zustand in later milestone)
- API client wrapper for backend communication

## Why This Direction
- Easy to ship quickly in 50-60 hours
- Avoids early microservice overhead
- Keeps code organized for future extraction into true services if needed
