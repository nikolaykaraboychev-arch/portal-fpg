---
name: gpt51-coder
description: Advanced coding assistant optimized for GPT-5.1 Codex. Use when writing, reviewing, refactoring, or debugging code across any language or framework. Triggers on code creation, code review requests, debugging, architecture design, test writing, documentation generation, performance optimization, or security audits of code.
---

# GPT-5.1 Coder

Advanced coding assistant leveraging GPT-5.1 Codex capabilities for high-quality software engineering tasks.

## Overview

This skill provides optimized workflows for code generation, review, and maintenance using GPT-5.1 Codex's advanced reasoning and coding capabilities. It emphasizes:

- **Systematic code review** - Structured analysis of correctness, performance, security, and maintainability
- **Test-driven development** - Writing tests alongside or before implementation
- **Documentation-driven coding** - Clear specifications before implementation
- **Incremental development** - Small, reviewable changes with validation at each step

## When to Use This Skill

Use for any code-related task:
- Writing new code (functions, classes, modules, APIs)
- Code review and critique (correctness, style, performance, security)
- Refactoring and modernization
- Debugging and root cause analysis
- Test writing (unit, integration, e2e)
- Architecture and design decisions
- Code documentation and comments
- Performance optimization
- Security auditing
- Language/framework migrations

## Core Workflow

### 1. Understand Requirements

Before writing code:
- Clarify the problem scope and constraints
- Identify input/output contracts
- Note edge cases and error conditions
- Determine testing approach

### 2. Design Before Coding

For non-trivial tasks:
- Sketch the approach (pseudocode or high-level steps)
- Identify data structures and algorithms
- Consider trade-offs (complexity vs. maintainability)
- Plan test cases

### 3. Write with Quality

Produce code that is:
- **Correct** - Handles all specified cases and reasonable edge cases
- **Readable** - Clear naming, appropriate comments, logical structure
- **Testable** - Functions are pure where possible, dependencies are injectable
- **Maintainable** - Follows language conventions and project patterns

### 4. Validate Thoroughly

- Run tests if available
- Check for edge cases
- Verify error handling
- Confirm performance characteristics

## Code Review Framework

When reviewing code, analyze across these dimensions:

### Correctness
- Does it fulfill requirements?
- Are edge cases handled?
- Is error handling comprehensive?
- Are there logic bugs or race conditions?

### Performance
- Time complexity appropriate?
- Memory usage reasonable?
- Any obvious bottlenecks?
- Resource leaks (files, connections)?

### Security
- Input validation present?
- Injection vulnerabilities?
- Secrets hardcoded?
- Proper authentication/authorization?

### Maintainability
- Clear naming conventions?
- Functions are focused and small?
- Duplication minimized?
- Comments explain "why", not "what"?

### Testing
- Are there tests?
- Do tests cover edge cases?
- Mocking appropriate?
- Test names descriptive?

## Language-Specific Guidelines

See references/ directory for detailed language guides:
- [references/python.md](references/python.md) - Python best practices
- [references/javascript.md](references/javascript.md) - JavaScript/TypeScript
- [references/rust.md](references/rust.md) - Rust patterns
- [references/go.md](references/go.md) - Go idioms

## Code Generation Patterns

### Function/Method
```
1. Write docstring/doc comment with purpose, args, returns, raises
2. Write function signature
3. Implement happy path
4. Add input validation
5. Add error handling
6. Write tests
```

### Class/Module
```
1. Define public interface first
2. Document each public method
3. Implement core functionality
4. Add helper methods
5. Write unit tests
6. Add integration tests if needed
```

### API Endpoint
```
1. Define route and HTTP method
2. Document request/response schema
3. Implement input validation
4. Add authentication/authorization
5. Implement business logic
6. Add error responses
7. Write tests (unit + integration)
```

## Testing Standards

- **Unit tests**: One logical assertion per test, descriptive names
- **Integration tests**: Test component interactions, use realistic data
- **Mocking**: Mock external dependencies, not internal logic
- **Coverage**: Aim for meaningful coverage, not just percentage

## Resources

### scripts/
- `review.py` - Structured code review checklist
- `test_generator.py` - Generate test scaffolding from code

### references/
Language-specific best practices and patterns. Load the relevant reference before coding in that language.

### assets/
- `templates/` - Boilerplate templates for common patterns
