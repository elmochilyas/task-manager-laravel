# MCD - Modèle Conceptuel de Données

## Entités

### USER
| Attribut | Type | Contraintes |
|----------|------|--------------|
| id | INTEGER | PK |
| name | VARCHAR(255) | |
| email | VARCHAR(255) | UNIQUE, NOT NULL |
| password | VARCHAR(255) | NOT NULL |
| email_verified_at | TIMESTAMP | NULLABLE |
| remember_token | VARCHAR(100) | NULLABLE |
| created_at | TIMESTAMP | |
| updated_at | TIMESTAMP | |

### CATEGORY
| Attribut | Type | Contraintes |
|----------|------|--------------|
| id | INTEGER | PK |
| name | VARCHAR(255) | NOT NULL |
| description | TEXT | NULLABLE |
| created_at | TIMESTAMP | |
| updated_at | TIMESTAMP | |

### TASK
| Attribut | Type | Contraintes |
|----------|------|--------------|
| id | INTEGER | PK |
| user_id | INTEGER | FK, NOT NULL |
| category_id | INTEGER | FK, NULLABLE |
| title | VARCHAR(255) | NOT NULL |
| description | TEXT | NULLABLE |
| status | ENUM | NOT NULL |
| due_date | TIMESTAMP | NULLABLE |
| created_at | TIMESTAMP | |
| updated_at | TIMESTAMP | |

## Associations

```
┌─────────────┐          ┌─────────────┐
│    USER     │          │    TASK    │
│  (1,N)      │◄────────►│  (N,1)     │
│             │  CRÉER   │            │
└─────────────┘          └─────────────┘

┌─────────────┐          ┌─────────────┐
│  CATEGORY   │          │    TASK    │
│  (1,N)      │◄────────►│  (N,1)     │
│             │ POSSÉDER │            │
└─────────────┘          └─────────────┘
```

## Cardinalités

| Association | Cardinalité | Description |
|-------------|-------------|-------------|
| USER → TASK | 1:N | Un utilisateur peut créer plusieurs tâches |
| TASK → USER | N:1 | Une tâche appartient à un seul utilisateur |
| CATEGORY → TASK | 1:N | Une catégorie peut contenir plusieurs tâches |
| TASK → CATEGORY | N:1 | Une tâche appartient à une seule catégorie |

## Modèle Graphique

```
┌──────────────────────────────┐
│           USER               │
├──────────────────────────────┤
│ PK │ id                      │
│    │ name                    │
│    │ email (UNIQUE)          │
│    │ password                │
│    │ email_verified_at       │
│    │ remember_token         │
│    │ created_at             │
│    │ updated_at             │
└──────────────────────────────┘
            │
            │ 1:N
            │
            ▼
┌──────────────────────────────┐
│           TASK               │
├──────────────────────────────┤
│ PK │ id                      │
│ FK │ user_id ───────────────┼──► USER
│ FK │ category_id ────────────┼──► CATEGORY
│    │ title                   │
│    │ description            │
│    │ status                 │
│    │ due_date (NULLABLE)    │
│    │ created_at             │
│    │ updated_at             │
└──────────────────────────────┘
            ▲
            │
            │ N:1
            │
┌──────────────────────────────┐
│         CATEGORY            │
├──────────────────────────────┤
│ PK │ id                      │
│    │ name                    │
│    │ description            │
│    │ created_at             │
│    │ updated_at             │
└──────────────────────────────┘
```

## Légende

- **PK** : Clé Primaire (Primary Key)
- **FK** : Clé Étrangère (Foreign Key)
- **UNIQUE** : Contrainte d'unicité
- **NULLABLE** : Peut être null
- **ENUM** : Énumération (ex: pending, in_progress, completed)