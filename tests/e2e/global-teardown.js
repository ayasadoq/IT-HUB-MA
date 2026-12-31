const { execFileSync } = require('node:child_process');

async function globalTeardown() {
    // The CI database is isolated and removed with its container.
    if (process.env.E2E_DISPOSABLE_DB === '1') return;

    const user = process.env.DB_USER;
    const password = process.env.DB_PASSWORD;
    const database = process.env.DB_NAME || 'ithub_marocain';
    if (!user || !password) {
        throw new Error('DB_USER and DB_PASSWORD must be configured for E2E cleanup.');
    }

    const cleanupSql = [
        "DELETE FROM registrations WHERE email LIKE 'e2e-%@example.test'",
        "DELETE FROM users_public WHERE email LIKE 'e2e-%@example.test'",
        "DELETE FROM events WHERE title LIKE 'E2E Event %'"
    ].join('; ');

    execFileSync('docker', [
        'compose', 'exec', '-T', '-e', `MYSQL_PWD=${password}`, 'db', 'mysql',
        `--user=${user}`, `--database=${database}`, '--execute', cleanupSql
    ], { stdio: 'inherit' });
}

module.exports = globalTeardown;
