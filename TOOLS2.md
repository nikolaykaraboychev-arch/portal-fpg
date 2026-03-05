# TOOLS.md - Local Notes

## Environment

* OS: macOS
* User: nikolay
* Home: /Users/nikolay

## OpenClaw

* Gateway URL: http://127.0.0.1:18789
* Browser Relay: http://127.0.0.1:18792
* Main config: /Users/nikolay/.openclaw/openclaw.json
* Gateway LaunchAgent: /Users/nikolay/Library/LaunchAgents/ai.openclaw.gateway.plist
* Logs:

  * /Users/nikolay/.openclaw/logs/gateway.log
  * /Users/nikolay/.openclaw/logs/gateway.err.log

## Models

* openai/gpt-5.2 -> architecture, final reasoning, complex decisions
* openai/gpt-5.1-codex -> coding, refactor, debugging, migrations

## Agents

* orchestrator -> main execution agent
* architect -> design / planning
* coder -> implementation-heavy tasks
* reviewer -> review-only
* surgeon -> minimal targeted fixes

## Safe Paths

* /Users/nikolay/portal-fpg/**
* /Users/nikolay/projects/**
* /Users/nikolay/Desktop/**

## File Rules

* Always use absolute paths.
* Read before edit.
* If write/edit is blocked in project path, write temp file on Desktop and move with exec.
* Never run source files directly as shell commands.

## Validation

* PHP syntax: php -l /absolute/path/to/file.php

## Browser

* Chrome extension path: /Users/nikolay/.openclaw/browser/chrome-extension
* Browser Relay badge should be ON before browser tasks.

## Telegram

* Bot: @KaraboychevBot
* If group messages are missed: BotFather -> /setprivacy -> Disable
* Restart gateway after Telegram config changes.
