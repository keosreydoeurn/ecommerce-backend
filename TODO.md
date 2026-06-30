- [x] Fix migration creation usage: don't pass multiple names to make:migration
- [ ] Implement idempotent seeder to create/update exactly one admin user
- [x] Wire AdminUserSeeder into DatabaseSeeder

- [x] Run migrations + seed to verify (php artisan migrate:fresh --seed --force)
  - Migrations now complete successfully
  - Admin seeder runs

