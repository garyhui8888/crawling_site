# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

This is a PHP-based web application presenting enterprise crawling services, built with a simple routing system and organized around industry-specific content. The project includes a comprehensive Claude Code Template setup with specialized agents, custom commands, and workflow automation hooks.

## Architecture

**Backend**: PHP 8.3 with Apache server
- Simple file-based routing system in `index.php:11-55`
- Page components in `pages/` directory with modular structure
- Shared includes (`includes/header.php`, `includes/footer.php`)
- Static assets in `assets/css/` and `assets/js/`

**Docker Setup**:
- `docker-compose.yml` configures PHP 8.3-Apache container
- PostgreSQL extensions installed for potential database integration
- Port 8082 exposed for local development

**Development Commands**:
```bash
# Start the application
docker-compose up -d

# Access the application
http://localhost:8082

# Stop the application
docker-compose down
```

## Context Management Rules

- **MUST view/create context files**: Before any work, check `.claude/tasks/context_session_x.md` for session context (x = session ID)
- **MUST update context**: After completing work, update the context file for future reference
- Context files contain project plans, progress, and decisions for continuity across sessions

## Specialized Agents

Access to 11 specialized sub-agents for different domains:

- **vercel-ai-sdk-v5-expert**: Vercel AI SDK tasks (mandatory consultation)
- **shadcn-ui-builder**: UI building & tweaking (mandatory consultation)
- **code-reviewer**: Security, architecture, and best practices review
- **frontend-expert**: Modern React/TypeScript/Tailwind frontend development
- **nextjs-expert**: Next.js application development and optimization
- **python-backend-expert**: FastAPI/Django backend with uv package management
- **technical-documentation-writer**: API docs, user guides, technical content
- **kiro-requirement**: Requirements analysis and specification development
- **kiro-design**: Technical design documents from requirements
- **kiro-plan**: Implementation task lists from designs
- **kiro-executor**: Focused task execution from specifications

Sub agents do research and planning, but you perform the actual implementation. Always pass the context file (`.claude/tasks/context_session_x.md`) to sub agents and read their documentation before executing.

## Custom Commands (KC Commands)

- `/kc:split-task {feature}`: Break features into numbered subtasks under `./docs/specs/{feature}/tasks/`
- `/kc:impl {task-id}`: Implement tasks with automated review, testing, and PR creation
- `/kc:bug-fix {issue-id}`: Automated bug fixing workflow from GitHub issues
- `/kc:pr-list`: Display prioritized open PRs with summaries

## Automated Workflows (Hooks)

- **Security**: Prevents dangerous commands and AI commit signatures via `deny_check.sh` and `check_ai_commit.sh`
- **Code Quality**: Auto-formatting with `formatter.sh` after file edits (Write|Edit|MultiEdit)
- **Developer Experience**: Sound notifications for status changes using system audio

## Development Workflow

1. Check/create session context file before starting work
2. Start local environment with `docker-compose up -d`
3. Consult mandatory agents for their domains (Vercel AI SDK, shadcn/ui)
4. Use KC commands for structured feature development
5. Update context file after completing work
6. Hooks automatically handle security, formatting, and notifications

## Code Organization

- **Routes**: Defined in `index.php:11-55` as associative array mapping URLs to page files
- **Pages**: Individual PHP files in `pages/` directory, organized by feature areas
- **Industries**: Specialized pages for different industry verticals (automotive, pharmaceuticals, beauty, electronics, fashion)
- **Services**: Strategic intelligence, operational excellence, innovation partnership
- **Resources**: Whitepapers, webinars, case studies, API documentation
- **Styling**: CSS organized in `assets/css/styles.css` with enterprise design system

## Adding New Pages

1. Create new PHP file in appropriate `pages/` subdirectory
2. Add route mapping to `$routes` array in `index.php:11-55`
3. Follow existing page structure and include patterns
4. Update navigation if needed in shared header/footer components