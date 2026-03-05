# Python Best Practices

## Style
- Follow PEP 8
- Use `black` for formatting
- Use `isort` for import sorting
- Maximum line length: 88 (black default)

## Typing
- Use type hints everywhere
- Use `from __future__ import annotations` for Python < 3.10
- Prefer `|` over `Union`, `list` over `List` (Python 3.9+)

## Documentation
- Google-style docstrings
- Document exceptions raised
- Include usage examples for complex functions

## Patterns
- Prefer dataclasses over raw dicts
- Use `pathlib` over `os.path`
- Use `enum` for constants
- Use context managers for resources

## Testing
- `pytest` as the framework
- Fixtures for setup
- Parametrize for multiple cases
- Mock at boundaries
