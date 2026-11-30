# Qoliber Agent Readiness UCP

[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE.md) [![Packagist](https://img.shields.io/packagist/v/qoliber/agent-readiness-ucp.svg)](https://packagist.org/packages/qoliber/agent-readiness-ucp)

`qoliber/agent-readiness-ucp` advertises the enabled Qoliber UCP catalog in the Agent Readiness API catalog and ARD discovery. It has no settings of its own: an entry appears for an HTTPS store view where both Agent Readiness and the UCP catalog are enabled.

Requires PHP 8.3 or later, `qoliber/agent-readiness` and `qoliber/ucp`. It is part of the `qoliber/ai-readiness-suite` metapackage.

```sh
composer require qoliber/agent-readiness-ucp
bin/magento module:enable Qoliber_AgentReadinessUcp
bin/magento setup:upgrade
```

## Contributing

Issues and pull requests are welcome at [github.com/qoliber/agent-readiness-ucp](https://github.com/qoliber/agent-readiness-ucp). See [CONTRIBUTING.md](CONTRIBUTING.md); [AGENTS.md](AGENTS.md) has the same guidance for AI coding agents.

## Security

Report vulnerabilities privately as described in [SECURITY.md](SECURITY.md), never in a public issue.

## License

[MIT](LICENSE.md) © Qoliber. Commercial support and custom work: [qoliber.com](https://qoliber.com).
