# MLD - Modèle Logique de Données

## Table Definitions

### USERS Table

| Colonne | Type | Contraintes |
|--------|------|-------------|
| id | BIGINT UNSIGNED | PRIMARY KEY, AUTO_INCREMENT |
| name | VARCHAR(255) | NOT NULL |
| email | VARCHAR(255) | UNIQUE, NOT NULL |
| email_verified_at | TIMESTAMP | NULLABLE |
| password | VARCHAR(255) | NOT NULL |
| remember_token | VARCHAR(100) | NULLABLE |
| created_at | TIMESTAMP | NULLABLE |
| updated_at | TIMESTAMP | NULLABLE |

### CATEGORIES Table

| Colonne | Type | Contraintes |
|--------|------|-------------|
| id | BIGINT UNSIGNED | PRIMARY KEY, AUTO_INCREMENT |
| name | VARCHAR(255) | NOT NULL |
| description | TEXT | NULLABLE |
| created_at | TIMESTAMP | NULLABLE |
| updated_at | TIMESTAMP | NULLABLE |

### TASKS Table

| Colonne | Type | Contraintes |
|--------|------|-------------|
| id | BIGINT UNSIGNED | PRIMARY KEY, AUTO_INCREMENT |
| user_id | BIGINT UNSIGNED | NOT NULL, FK → USERS(id) ON DELETE CASCADE |
| category_id | BIGINT UNSIGNED | NOT NULL, FK → CATEGORIES(id) ON DELETE CASCADE |
| title | VARCHAR(255) | NOT NULL |
| description | TEXT | NULLABLE |
| status | ENUM('pending', 'in_progress', 'completed') | DEFAULT 'pending' |
| due_date | DATE | NULLABLE |
| created_at | TIMESTAMP | NULLABLE |
| updated_at | TIMESTAMP | NULLABLE |

## Indexes

| Index | Table | Colonnes | Type |
|-------|-------|----------|------|
| PRIMARY | USERS | id | PRIMARY KEY |
| PRIMARY | CATEGORIES | id | PRIMARY KEY |
| PRIMARY | TASKS | id | PRIMARY KEY |
| FOREIGN | TASKS | user_id | FOREIGN KEY |
| FOREIGN | TASKS | category_id | FOREIGN KEY |
| idx_tasks_user_status | TASKS | user_id, status | INDEX |

## Relations

```
┌──────────────┐       ┌──────────────┐
│    USERS    │        │    TASKS     │
│   (1,N)     │◄─────  │   (N,1)      │
│  CRÉER      │        │              │
└──────────────┘       └──────────────┘
       │
       │ ON DELETE CASCADE
       ▼
┌──────────────┐       ┌──────────────┐
│  CATEGORIES  │       │    TASKS     │
│   (1,N)      │◄───── │   (N,1)      │
│  POSSÉDER    │       │              │
└──────────────┘       └──────────────┘
       │
       │ ON DELETE CASCADE
       ▼
```

## Schéma Relationnel

```
USERS
├── id (PK)
├── name
├── email (UNIQUE)
├── password
├── email_verified_at
├── remember_token
├── created_at
└── updated_at

CATEGORIES
├── id (PK)
├── name
├── description
├── created_at
└── updated_at

TASKS
├── id (PK)
├── user_id (FK → USERS.id, ON DELETE CASCADE)
├── category_id (FK → CATEGORIES.id, ON DELETE CASCADE)
├── title
├── description
├── status (ENUM: pending, in_progress, completed)
├── due_date
├── created_at
└── updated_at
```

## Schema Design

```
╔═══════════════════════════════════════════════════════════════╗
║                         USERS                                 ║
╠═══════════════════════════════════════════════════════════════╣
║  id               │ BIGINT UNSIGNED     │ PK, AUTO_INCREMENT  ║
║  name             │ VARCHAR(255)        │ NOT NULL            ║
║  email            │ VARCHAR(255)        │ UNIQUE, NOT NULL    ║
║  password         │ VARCHAR(255)        │ NOT NULL            ║
║  email_verified_at│ TIMESTAMP           │ NULLABLE            ║
║  remember_token   │ VARCHAR(100)        │ NULLABLE            ║
║  created_at       │ TIMESTAMP           │ NULLABLE            ║
║  updated_at       │ TIMESTAMP           │ NULLABLE            ║
╚═══════════════════════════════════════════════════════════════╝
                              │
                              │ 1:N
                              ▼
╔═══════════════════════════════════════════════════════════════════════════╗
║                              TASKS                                        ║
╠═══════════════════════════════════════════════════════════════════════════╣
║  id             │ BIGINT UNSIGNED     │ PK, AUTO_INCREMENT                ║
║  user_id        │ BIGINT UNSIGNED     │ FK → USERS(id), NOT NULL          ║
║  category_id    │ BIGINT UNSIGNED     │ FK → CATEGORIES(id), NULL         ║
║  title          │ VARCHAR(255)        │ NOT NULL                          ║
║  description    │ TEXT                │ NULLABLE                          ║
║  status         │ ENUM                │ DEFAULT 'pending'                 ║
║  due_date       │ DATE                │ NULLABLE                          ║
║  created_at     │ TIMESTAMP           │ NULLABLE                          ║
║  updated_at     │ TIMESTAMP           │ NULLABLE                          ║
╚═══════════════════════════════════════════════════════════════════════════╝
                              ▲
                              │
                              │ N:1
                              │
╔═══════════════════════════════════════════════════════════════════════╗
║                        CATEGORIES                                     ║
╠═══════════════════════════════════════════════════════════════════════╣
║  id             │ BIGINT UNSIGNED    │ PK, AUTO_INCREMENT             ║
║  name           │ VARCHAR(255)       │ NOT NULL                       ║
║  description    │ TEXT               │ NULLABLE                       ║
║  created_at     │ TIMESTAMP          │ NULLABLE                       ║
║  updated_at     │ TIMESTAMP          │ NULLABLE                       ║
╚═══════════════════════════════════════════════════════════════════════╝
```

## Contraintes d'Intégrité

| Contrainte | Description |
|-----------|-------------|
| ON DELETE CASCADE | Supprime les tâches associées quand l'utilisateur ou la catégorie est supprimé |
| UNIQUE | L'email doit être unique pour chaque utilisateur |
| DEFAULT | Le statut par défaut d'une tâche est 'pending' |