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

## Phase 1 Decisions
- **Date**: 2026-07-28

### Scope
- Construct complete DDL SQL schema in `database/schema.sql` covering all 8 system tables (`users`, `jemaat`, `anggaran`, `transaksi`, `proposal_kegiatan`, `inbox`, `feedback`, `jurnal`).
- Provide `database/seeder.sql` containing default test accounts for all 4 roles (Gembala, Bendahara, Sekretaris, Jemaat).

### Implementation Approach
- **Page-Based Routing (Option A)**: Adopt explicit file-based page routing (`auth/login.php`, `auth/register.php`, `modules/dashboard/index.php`) for maximum reliability on InfinityFree hosting.
- **UI Base Architecture**: Build reusable layout templates in `includes/header.php`, `includes/footer.php`, and `includes/sidebar.php` powered by Bootstrap 5 & custom CSS.
- **Security Standards**: Use `PDO` prepared statements and `password_hash()` (BCRYPT) for user authentication & session guards.

## Phase 2 Decisions
- **Date**: 2026-07-28

### Scope & Features
- **Master Data Jemaat**: Full CRUD module for Sekretaris with search, pagination, and strict 16-digit NIK uniqueness validation. Account creation during Jemaat insertion is optional via checkbox.
- **Proposal Kegiatan**: Proposal creation & file upload module for Sekretaris. Supports PDF, DOC, and DOCX files up to 5MB, stored in `uploads/proposals/`.
- **Inbox & Notifications**: Submitting a proposal automatically creates an unread notification record in `inbox` for `role_target = 'Bendahara'`. Built dedicated inbox viewer in `modules/inbox/index.php`.

## Phase 3 Decisions
- **Date**: 2026-07-28

### Scope & Approach
- **Implementation Approach**: Option A (Line-Item Approval). Each budget item (pos anggaran) is evaluated individually by Gembala (`Approved` / `Rejected`).
- **Revisi & Resubmit Draft**: When an item is `Rejected` with revision notes by Gembala, Bendahara can update the budget item details and resubmit (status resets to `Pending`).
- **Inbox Notifications Integration**:
  - Submitting/Resubmitting a draft budget item generates an unread notification in `inbox` targeted to `role_target = 'Gembala'`.
  - Approval or rejection by Gembala triggers an unread notification in `inbox` targeted to the creator (`user_id_target`) or `role_target = 'Bendahara'`.
- **Budget Item Attributes**: Fields include `tahun`, `nama_pos`, `jumlah_anggaran` (decimal 15,2), `keterangan`, `status_approval` (`Pending`/`Approved`/`Rejected`), `catatan_revisi`, `created_by`, and `approved_by`.

