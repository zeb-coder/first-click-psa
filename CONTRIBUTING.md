# Contributing to First Click

Thank you for considering contributing to First Click! We welcome contributions from the community.

## How to Contribute

### Reporting Bugs

If you find a bug, please open an issue with:
- A clear title and description
- Steps to reproduce the issue
- Expected vs actual behavior
- Your environment (PHP version, OS, etc.)
- Screenshots if applicable

### Suggesting Features

We love new ideas! To suggest a feature:
- Open an issue with the "enhancement" label
- Describe the feature and its benefits
- Explain how it would work
- Provide examples if possible

### Pull Requests

1. **Fork the repository**
2. **Create a feature branch**
   ```bash
   git checkout -b feature/your-feature-name
   ```

3. **Make your changes**
   - Write clean, readable code
   - Follow Laravel coding standards
   - Add comments where necessary
   - Update documentation if needed

4. **Test your changes**
   ```bash
   php artisan test
   ```

5. **Commit your changes**
   ```bash
   git commit -m "Add: Brief description of your changes"
   ```

6. **Push to your fork**
   ```bash
   git push origin feature/your-feature-name
   ```

7. **Open a Pull Request**
   - Provide a clear description
   - Reference any related issues
   - Include screenshots for UI changes

## Coding Standards

### PHP
- Follow PSR-12 coding standards
- Use type hints where possible
- Write descriptive variable and method names
- Keep methods focused and concise

### Blade Templates
- Use proper indentation
- Keep logic minimal in views
- Use components for reusable elements

### JavaScript
- Use modern ES6+ syntax
- Keep Alpine.js directives simple
- Comment complex logic

### CSS
- Use Tailwind utility classes
- Follow mobile-first approach
- Keep custom CSS minimal

## Code Formatting

Run Laravel Pint before committing:
```bash
./vendor/bin/pint
```

## Testing

- Write tests for new features
- Ensure all tests pass before submitting PR
- Aim for good test coverage

```bash
php artisan test
```

## Commit Message Guidelines

Use clear, descriptive commit messages:

- `Add:` for new features
- `Fix:` for bug fixes
- `Update:` for changes to existing features
- `Remove:` for removed features
- `Refactor:` for code refactoring
- `Docs:` for documentation changes

Examples:
```
Add: Room search functionality
Fix: Booking date validation issue
Update: Admin dashboard statistics
```

## Development Setup

1. Follow the setup instructions in [README.md](README.md)
2. Create a `.env` file from `.env.example`
3. Run migrations and seeders
4. Start the development server

## Questions?

Feel free to open an issue for any questions or clarifications.

## Code of Conduct

- Be respectful and inclusive
- Welcome newcomers
- Focus on constructive feedback
- Help others learn and grow

Thank you for contributing to First Click! 🎉
