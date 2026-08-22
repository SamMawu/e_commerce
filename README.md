# Adaptive Hybrid Collaborative Filtering (AHCF) E-Commerce Recommendation System

## Overview

This project is a web-based e-commerce platform with an **Adaptive Hybrid Collaborative Filtering (AHCF)** recommendation engine. The system personalizes product recommendations by learning from users' explicit and implicit interactions and adapting as their interests change over time.

The project addresses the limitations of static product listings that present the same products to every customer regardless of browsing history, purchases, ratings, likes, or changing interests.

## Objectives

- Develop a database-driven e-commerce web application for registration, authentication, browsing, and ordering.
- Track meaningful user interactions and assign different preference weights to each interaction.
- Apply time decay so recent behaviour has greater influence than older behaviour.
- Combine content-based preferences, similar-user behaviour, and product popularity into a hybrid recommendation score.
- Provide administrative tools for product and order management.
- Test the system and verify that recommendations respond to demonstrated and shifting user preferences.

## Key Features

### Customer Features

- User registration and login
- Product catalogue browsing
- Product details
- Product likes and unlikes
- Product ratings and rating removal
- Saved products
- Product purchasing
- Automatic stock checking
- Personalized product recommendations
- Recommendation adaptation based on changing behaviour

### Admin Features

- Add products
- Delete products
- View customer orders
- Update order status
- Manage the product catalogue

## AHCF Recommendation Approach

The recommendation engine combines explicit and implicit behavioural evidence.

### Interaction Weights

| Interaction | Preference Weight |
|---|---:|
| Purchase | +5 |
| Rating | +4 |
| Like | +3 |
| View | +1 |
| Unlike | -3 |
| Remove rating | -4 |

Positive actions increase a user's preference profile, while negative actions reduce it.

### Time Decay

Older interactions receive less influence than recent interactions.

| Interaction age | Decay factor |
|---|---:|
| Most recent week | 1.0 |
| Most recent month | 0.7 |
| Older interactions | 0.4 |

This allows the recommendation engine to respond when a customer's interests shift between product categories.

### Hybrid Recommendation Formula

The implemented engine combines the user's content/preference score, collaborative score, product rating, and product likes:

```text
final_score(p) =
    (content_score × 1.5)
    + (collab_score × 0.4)
    + average_rating
    + (min(likes, 10) × 0.2)
```

Candidate products are ranked by the final score and the highest-ranked products are presented as recommendations.

## Recommendation Workflow

```text
User Interaction
       ↓
Interaction Logged
       ↓
Preference Weight Assigned
       ↓
Time Decay Applied
       ↓
User Preference Profile
       ↓
Similar Users Identified
       ↓
Collaborative Scores Calculated
       ↓
Content + Collaborative + Popularity
       ↓
Hybrid AHCF Score
       ↓
Products Ranked
       ↓
Personalized Recommendations
```

When a user begins interacting more with another category, recent interactions receive greater influence, allowing the new category to rise in the recommendation list.

## Technology Stack

| Component | Technology |
|---|---|
| Frontend | HTML, CSS, JavaScript |
| Backend | PHP |
| Database | MySQL |
| Local Server | XAMPP / Apache |
| IDE | Visual Studio Code |
| Authentication | Google OAuth 2.0 |
| Browser | Google Chrome |

## System Architecture

The application follows a three-tier structure:

```text
+----------------------------+
|       Presentation Layer   |
|   HTML / CSS / JavaScript  |
+-------------+--------------+
              |
              v
+----------------------------+
|      Application Layer     |
| PHP + AHCF Recommendation  |
| Engine + Business Logic    |
+-------------+--------------+
              |
              v
+----------------------------+
|          Data Layer        |
|          MySQL             |
+----------------------------+
```

## Main System Components

- **Authentication module** — registration, login, and Google OAuth.
- **Shopping module** — catalogue browsing, product details, saved products, and purchases.
- **Interaction-tracking module** — records views, likes, unlikes, ratings, rating removals, and purchases.
- **AHCF recommendation engine** — calculates preference, collaborative, and popularity signals and produces ranked recommendations.
- **Administration module** — manages products and customer orders.
- **MySQL database** — stores users, products, orders, interactions, likes, ratings, and related records.

## Setup

### Requirements

Install:

- XAMPP
- Apache
- MySQL
- PHP
- Visual Studio Code
- Google Chrome

### 1. Place the project in XAMPP

Copy the project directory into:

```text
C:\xampp\htdocs\
```

For example:

```text
C:\xampp\htdocs\AHCF-E-Commerce\
```

### 2. Start XAMPP

Open XAMPP Control Panel and start:

```text
Apache
MySQL
```

### 3. Create the database

Open:

```text
http://localhost/phpmyadmin
```

Create the required database and import the project's SQL/database structure if an SQL export is provided.

### 4. Configure the database connection

Set the PHP database configuration to match the local MySQL installation.

Typical XAMPP development settings are:

```text
Host: localhost
Username: root
Password:
Database: <project_database_name>
```

Use the actual database name configured by the project.

### 6. Run the application

Open the project in a browser:

```text
http://localhost/AHCF-E-Commerce/
```

Replace the folder name if your project directory uses a different name.

## Testing

The project includes functional testing of the major application and recommendation features.

Test cases include:

- New-user registration
- Existing-email registration rejection
- Valid login
- Invalid login
- Protected-page access
- Product viewing
- Like/unlike operations
- Rating and rating changes
- Purchase with available stock
- Purchase exceeding available stock
- Cold-start behaviour
- Recommendations for active users
- Preference shifting between categories
- Product administration
- Order-status updates
- Protection of admin pages

### Recommendation Tests

The recommendation-specific tests verify that:

1. A new user receives the appropriate cold-start response.
2. An active user's preferred categories influence recommendations.
3. Purchased products can be excluded from recommendations.
4. Negative interactions affect preference scores.
5. A shift to a new category causes that category to become more prominent in recommendations.
6. Similar-user behaviour can contribute to another user's recommendations.

## Preference-Shift Example

```text
Earlier behaviour
      ↓
High interest in Phones
      ↓
User begins viewing / liking / rating Computers
      ↓
Recent Computer interactions receive greater influence
      ↓
Computer preference score increases
      ↓
Computer products rise in recommendations
```

This is the main adaptive behaviour targeted by the project.

## Scope and Limitations

- Collaborative similarity is calculated at request time and may require optimization for very large user populations.
- Content-based matching operates primarily at the product-category level rather than detailed attributes such as brand, price, or full textual descriptions.
- Recommendation evaluation is functional and observational rather than a large-scale statistical study with live users.
- Purchases are simulated and no real payment gateway is integrated.
- External delivery and logistics services are outside the scope of the project.

## Research Focus

The central research focus is **shifting user preferences in e-commerce recommendation systems**.

The system does not treat all historical interactions as equally important. Recent behaviour receives greater influence through the time-decay mechanism, allowing recommendations to change as customer interests evolve.

## Academic Context

The project applies concepts from:

- Recommender systems
- Collaborative filtering
- Content-based filtering
- Hybrid recommendation
- Implicit feedback
- Explicit feedback
- Preference modelling
- Time decay
- Preference drift
- E-commerce personalization

The literature review uses the **PRISMA** model to structure the selection and review of related studies.

## Future Improvements

Potential extensions include:

- Precomputing user similarities for larger user populations.
- Using finer-grained product attributes.
- Introducing stronger statistical recommendation evaluation.
- Comparing AHCF against collaborative-only and content-only baselines.
- Integrating real payment gateways.
- Adding delivery and logistics integration.
- Using more advanced preference-drift models.
- Scaling the recommendation engine for larger user populations.

## Author

**Adaptive Hybrid Collaborative Filtering (AHCF) E-Commerce Recommendation System**

Academic project focused on adaptive personalization and shifting user preferences in e-commerce.
