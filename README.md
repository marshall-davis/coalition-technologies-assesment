# Task Master 0.1
A simple application for managing tasks. 

# Setup

## Database

By default, this project uses SQLite. However, the query statements used by the application are simply enough that Laravel's grammar 
engines will easily apply them to MySQL, Postgres, or SQLite (and probably any actually useful engine.)

### Configuration

The database configuration is typical for Laravel using standard environment variables.

### Seeding
Basic seeders are provided. Use the `--seed` flag on `migrate:fresh` or utilize `db:seed`. 

_Note:_ Seeders should be idempotent.

## Deployment

This application can be deployed via whatever method you choose to
deploy a Laravel application.

### Local Deployment
The easiest method for local deployment is `artisan serve` or
(recommended) using [Herd](https://herd.laravel.com/) or [Lerd](https://lerd.sh/). 

# Usage

The interface should be intuitive and instructions are provided
in-app.

1. Select a project via the drop-down.
   2. Projects can only be added via DB query at this time.
   3. Projects are currently immutable.
4. Add a task by entering a name in the last row and pressing `enter`.
5. Re-order tasks by dragging and dropping.
6. Delete tasks by clicking the trash bin icon.

# Future Versions
Pull requests are accepted.  
There is much to do in the form of:
* Task submission via blur.
* Testing
* Input sanitization
* Error handling
* The entire project management module :)
