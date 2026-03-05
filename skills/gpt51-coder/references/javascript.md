# JavaScript/TypeScript Best Practices

## TypeScript
- Enable strict mode
- Avoid `any` - use `unknown` when type is uncertain
- Use interfaces for object shapes
- Use type aliases for unions/complex types

## Style
- Use ESLint + Prettier
- Prefer `const` over `let`
- Use template literals
- Async/await over raw promises

## Patterns
- Destructure in function parameters
- Use optional chaining (`?.`)
- Nullish coalescing (`??`) over `||`
- Prefer modules (import/export)

## Testing
- Vitest or Jest
- Test behavior, not implementation
- Use factories for test data
- Mock external APIs

## Error Handling
- Always handle promise rejections
- Create custom error classes
- Don't swallow errors silently
