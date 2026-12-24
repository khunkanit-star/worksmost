# WorksMost

WorksMost is planned as a platform where each person can create a personal website. This repository currently contains only an early Node.js foundation and a coming-soon page; it is not ready for public signup or production use.

## Planned first release

- Personal websites with selectable profile, photos, links, posts, portfolio projects, and YouTube video links.
- Email confirmation by one-time code, sent from info@worksmost.com after SMTP is configured.
- A free allowance of 10 content items per account. Payment for additional items will be decided later.

Authentication, verification, content editing, uploads, database storage, rate limits and payments are **not implemented**.

## Run locally

Use Node.js 20 or later (check the version supported by your hosting plan).

```sh
npm test
npm start
```

Open http://localhost:3000. The server uses the `PORT` environment variable when supplied by the hosting environment. `GET /health` returns a basic health response. There are no external dependencies yet.

## Hosting and deployment

The intended hosting working directory is `/home/worksqcd/worksmost`. Before deploying, confirm its current Git remote, Node.js version, application startup settings and persistent storage locations. Keep credentials and future database and uploads outside the repository and the public web root.

GitHub Actions runs tests on pushes and pull requests. Automatic production deployment has not been configured: it requires verified SSH access, a host key, hosting-specific restart instructions, and appropriately scoped GitHub secrets. Do not deploy unreviewed code.
