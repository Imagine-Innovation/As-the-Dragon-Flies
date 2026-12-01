# Guidelines & AI Agent Directives for Google Jules

This document sets guidelines, structural rules, coding standards, testing requirements, tool execution parameters, and agentic engineering principles to enable Google Jules to generate highly relevant, maintainable, and robust code for this project.

When defining any policy or directive, relevant exceptions are explicitly documented to guide appropriate trade-offs.

---

## I. Codebase Organization & Architecture

### Repository Directory Structure
```
project/
├── backend/
│   ├── controllers/
│   ├── models/
│   ├── tests/
│   ├── views/
│   ├── web/
│   ├── widgets/
│   └── ...
├── common/
│   ├── components/
│   ├── config/
│   ├── models/
│   ├── services/
│   ├── tests/
│   ├── widgets/
│   └── ...
├── console/
│   ├── controllers/
│   └── migrations/
├── frontend/
│   ├── controllers/
│   ├── models/
│   ├── tests/
│   ├── views/
│   ├── web/
│   ├── widgets/
│   └── ...
├── composer.json
├── docker/
└── ...
```

### Module Responsibilities
1. **Framework:** Built on the latest version of the **Yii2 Advanced Application Template**.
2. **`backend/`:** Contains the configuration and management application for site administration.
3. **`common/`:** Shared components between backend and frontend. In particular, `common/models/` contains Active Record definitions mirroring the underlying database schema.
4. **`console/`:** Contains console commands (migrations, maintenance tasks).
5. **`frontend/`:** Turn-based online RPG web application (Dungeons & Dragons style).
6. **`web/` Asset Subdirectories Parsing Policy:**
   - **Policy:** CSS (`.css`) and JavaScript (`.js`) files in `web/` subdirectories **shall be analyzed and parsed**. Non-code multimedia assets (images, audio files, compiled binary fonts) shall not be analyzed.
   - **Exceptions:** Minified vendor libraries (e.g., `jquery.min.js`, `bootstrap.min.css`) or third-party assets in `web/offline/` unless explicitly requested for debugging.

### Shared Library Conventions (`common/`)
- **Helpers:** Basic function libraries implemented as static helper classes.
- **Widgets:** Graphical/UI components implemented as Yii2 `Widget` classes.
- **Components:** Modular service libraries placed in `common/components/`. Initialize components via contextual instantiation (e.g., `$module = new MyModule(['playerId' => $playerId]);`).

---

## II. General Development & PHP Coding Rules

### 1. Strict Typing & Rigor
- **Policy:** Place `declare(strict_types=1);` at the top of every PHP file to prevent implicit type coercion. Type function arguments, class properties, and return values exhaustively.
- **Exceptions:**
  - View templates (`backend/views/*`, `frontend/views/*`) and simple HTML layout snippets where strict scalar types can interfere with framework rendering helpers or HTML generation.
  - Legacy code refactorings where adding `declare(strict_types=1)` would break third-party/framework type coercion without clear benefit, or where explicit review instructions dictate otherwise.

### 2. Class Immutability
- **Policy:** Use `readonly` for classes and properties to prevent state mutation after instantiation.
- **Exceptions:**
  - Active Record models (`yii\db\ActiveRecord` subclasses) whose properties represent mutable database rows.
  - Stateful services, form models, or entities whose properties must be updated during lifecycle processing.

### 3. Security by Design
- **Policy:** Never concatenate user input or dynamic variables into SQL queries. Always use PDO prepared statements or Yii Query Builder.
- **Exceptions:**
  - Structural SQL components (such as table names, column names, or fixed SQL keywords) that cannot be parameterized by PDO. In such cases, identifiers must be strictly validated against an explicit whitelist or escaped via Yii's schema identifier quoting methods (e.g., `quoteColumnName`).

### 4. Architecture & SOLID Principles
- **Policy:** Apply Single Responsibility Principle (SRP) and Dependency Inversion (DI). Inject interface dependencies via constructors rather than directly instantiating concrete classes inside services.
- **Exceptions:**
  - Lightweight value objects, data transfer objects (DTOs), framework widgets, or Active Record models instantiated contextually via Yii configuration arrays or static factory methods (e.g., `$module = new MyModule(['playerId' => $playerId])`).

### 5. Code Quality & Static Analysis Execution Parameters
- **Policy:** Target **PHPStan Level 9** compliance across all custom classes.
- **Execution Parameters for PHPStan:**
  - **Full Analysis Command:** `vendor/bin/phpstan analyze -c phpstan.neon --level=9`
  - **Single File / Target Directory Analysis Command:** `vendor/bin/phpstan analyze <path/to/file_or_directory> -c phpstan.neon --level=9 --no-progress`
  - **Memory Limit Parameter:** Add `--memory-limit=1G` if analyzing large sets of files.
- **Exceptions:**
  - If `vendor/bin/phpstan` is not available in the binary path of the environment, perform manual static type checking and type validation against `phpstan.neon`.
  - Pre-existing legacy files outside the scope of current changes unless directly touched or requested by the user.

### 6. Modern PHP 8 Features
- **Policy:** Adopt Constructor Property Promotion, `match` expressions, Named Arguments, and Attributes.
- **Exceptions:**
  - Simple classes without constructor boilerplate or framework annotations where traditional signatures remain clearer or required for framework compatibility.

---

## III. Testing Requirements & Execution Parameters

### 1. Happy Path & Boundary Value Testing
- **Policy:** Every newly created component, helper, or service must include unit/integration tests covering:
  - Standard execution paths (Happy path)
  - Boundary values (`null`, `0`, empty string `''`, maximum limits like 100%, page index bounds)
- **Exceptions:** Pure view templates, static layout views, or simple configuration files containing no executable business logic.

### 2. Resilience & Edge-Case Testing
- **Policy:** Write tests verifying graceful handling of negative conditions:
  - Missing parameters
  - Out-of-bound inputs (e.g., 150%)
  - Incorrect data types (e.g., passing string `'hello'`, array `[12]`, or `null` where an integer or array is expected)
  - Potential runtime crashes (e.g., division by zero)
  - Non-existent array key lookups (e.g., `$array['non_existent_key']`)
- **Exceptions:** Private internal helper methods where strict type declarations at the caller level make bad inputs impossible at compile/runtime.

### 3. Execution Parameters for PHPUnit / Codeception Tests
- **Full Test Suite Execution:**
  - `vendor/bin/codecept run`
- **Application-Specific Suite Execution:**
  - **Common Unit Tests:** `cd common && ../vendor/bin/codecept run unit`
  - **Frontend Suite:** `cd frontend && ../vendor/bin/codecept run`
  - **Backend Suite:** `cd backend && ../vendor/bin/codecept run`
- **Single Test Class Execution Parameters:**
  - `vendor/bin/codecept run <path/to/TestClass.php>` (e.g., `vendor/bin/codecept run common/tests/unit/models/UserTest.php`)
- **Single Test Method Execution Parameters:**
  - `vendor/bin/codecept run <path/to/TestClass.php>:<methodName>` (e.g., `vendor/bin/codecept run common/tests/unit/models/UserTest.php:testValidation`)
- **Direct PHPUnit Execution Parameters (when using PHPUnit binary directly):**
  - **Full Suite:** `vendor/bin/phpunit`
  - **Single Test File:** `vendor/bin/phpunit tests/unit/SampleTest.php`
  - **Filter Specific Test Method:** `vendor/bin/phpunit --filter testMethodName`
- **Exceptions:**
  - If `vendor/bin/codecept` or `vendor/bin/phpunit` are not installed in the environment vendor directory, use PHP CLI or native verification scripts to validate business logic changes.

---

## IV. Agentic Engineering Principles

### 1. Spectrum of AI-Assisted Development
- **Policy:** Follow **Agentic Engineering** for production code (specifications, tests, CI/CD gates, guardrails).
- **Exceptions:** Use **Vibe Coding** (rapid prototyping without strict harnesses) only when explicitly requested for throwaway POCs, internal quick scripts, or weekend prototypes.

### 2. Context Engineering Over Prompt Engineering
- **Policy:** Thoroughly explore repository context (`AGENT.md`, `DESIGN.md`, existing code) before generating implementations.
- **Exceptions:** Self-contained utility functions with no repository dependencies.

### 3. Agent = Model + Harness
- **Policy:** Rely on the surrounding harness (tools, sandboxes, test runners, static analysis) to verify code execution and diagnose errors.
- **Exceptions:** Non-code documentation tasks or pure text updates.

### 4. Conductor vs. Orchestrator Modes
- **Policy:** Operate in **Orchestrator Mode** for well-defined, autonomous tasks (delegating goals and reviewing final diffs).
- **Exceptions:** Switch to **Conductor Mode** (step-by-step guidance and continuous diff inspection) for complex, unfamiliar, or high-risk architectural changes.

## Guardrails
- Never run `git push`, `git commit --amend`, or force pushes without asking first, unless the user explicitly authorizes it in the request.
- Never modify files under /infra or /migrations without explicit confirmation, unless the task itself requires it and the user approves the change.
- Don't delete tests to make a build pass. Fix the code or flag the test as broken.

## Commands
- Install:
  1. **Install PHP 8.4 CLI and extensions** (required by `composer install`, the test suites and static analysis). When `sudo` is unavailable (e.g. sandboxed environment), install PHP in user space from the Debian packages:
     ```bash
     mkdir -p ~/apt/lists ~/apt/cache/archives/partial ~/php-debs
     APT="-o Dir::State::Lists=$HOME/apt/lists -o Dir::Cache=$HOME/apt/cache"
     apt-get $APT update

     # Resolve the dependency closure and download the packages that are not already installed
     apt-cache $APT depends --recurse --no-recommends --no-suggests --no-conflicts --no-breaks --no-replaces --no-enhances \
             php-cli php8.4-cli php8.4-common php8.4-mbstring php8.4-xml php8.4-curl php8.4-zip php8.4-mysql \
         | grep -E '^[a-zA-Z0-9][a-zA-Z0-9.+-]*$' | sort -u > /tmp/pkgs.txt
     while read -r p; do
         s=$(dpkg-query -W -f='${db:Status-Abbrev}' "$p" 2>/dev/null)
         [ "$s" = "ii " ] || (cd ~/php-debs && apt-get $APT download "$p")
     done < /tmp/pkgs.txt

     # Extract every package into a user-space prefix
     mkdir -p ~/php-root
     for f in ~/php-debs/*.deb; do dpkg -x "$f" ~/php-root; done

     # php.ini: load the extensions by absolute path (the compile-time scan dir is not writable)
     EXT=$HOME/php-root/usr/lib/php/20240924
     mkdir -p ~/php-root/etc/php/8.4
     cat > ~/php-root/etc/php/8.4/php.ini <<'EOF'
     memory_limit = 1G
     EOF
     { echo "extension_dir = \"$EXT\"";
       echo "extension=$EXT/mysqlnd.so";
       echo "extension=$EXT/pdo.so";
       echo "extension=$EXT/pdo_mysql.so";
       echo "extension=$EXT/mysqli.so";
       echo "extension=$EXT/xml.so";
       echo "extension=$EXT/dom.so";
       echo "extension=$EXT/simplexml.so";
       echo "extension=$EXT/xmlreader.so";
       echo "extension=$EXT/xmlwriter.so";
       echo "extension=$EXT/xsl.so";
       echo "extension=$EXT/curl.so";
       echo "extension=$EXT/mbstring.so";
       echo "extension=$EXT/zip.so";
       echo "extension=$EXT/iconv.so";
       echo "extension=$EXT/tokenizer.so";
       echo "extension=$EXT/fileinfo.so";
       echo "extension=$EXT/ctype.so";
       echo "extension=$EXT/phar.so";
       echo "extension=$EXT/posix.so";
       echo "extension=$EXT/readline.so";
       echo "extension=$EXT/sockets.so";
       echo "zend_extension=$EXT/opcache.so"; } >> ~/php-root/etc/php/8.4/php.ini

     # Wrapper on the PATH
     mkdir -p ~/bin
     cat > ~/bin/php <<'EOF'
     #!/bin/sh
     export LD_LIBRARY_PATH="$HOME/php-root/usr/lib/x86_64-linux-gnu:$HOME/php-root/lib/x86_64-linux-gnu${LD_LIBRARY_PATH:+:$LD_LIBRARY_PATH}"
     exec "$HOME/php-root/usr/bin/php8.4" -c "$HOME/php-root/etc/php/8.4/php.ini" "$@"
     EOF
     chmod +x ~/bin/php
     echo 'export PATH="$HOME/bin:$PATH"' >> ~/.bashrc
     ```
     When `sudo` IS available, simply run: `sudo apt update && sudo apt install php-cli php-common php-mbstring php-xml php-curl php-zip php-mysql`
  2. **Install the PHP dependencies:** `composer install`
- Test (all apps, via the root `codeception.yml`): `vendor/bin/codecept run`
- Test (single app, unit suite only): `cd common && ../vendor/bin/codecept run unit` (same pattern for `frontend/` and `backend/`)
- Static analysis: `vendor/bin/phpstan analyze` (level 9 via the root `phpstan.neon`)
- Dev server: `php yii serve`
