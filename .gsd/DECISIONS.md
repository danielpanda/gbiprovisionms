# DECISIONS.md — Architectural Decision Log (ADR)

## ADR-001: Selection of Tech Stack & Deployment Constraints
- **Date**: 2026-07-28
- **Context**: Project requires hosting on InfinityFree (free hosting) with multi-role access and clear financial transparency.
- **Decision**: Use PHP Native (modular clean structure) with MySQL and Bootstrap 5 CDN/static assets.
- **Rationale**: InfinityFree does not support terminal access or Composer CLI during deployment. PHP Native ensures 100% compatibility and easy maintenance via phpMyAdmin.

## ADR-002: In-App Database Table Notification System
- **Date**: 2026-07-28
- **Context**: Need to inform roles about pending approvals, proposals, and feedback without external SMS/WhatsApp/Email paid gateway.
- **Decision**: Implement local notification table `inbox` in MySQL with `user_id`, `message`, `type`, `is_read`, and `created_at`.
- **Rationale**: Cost-effective, robust, and works natively across all hosting environments.
