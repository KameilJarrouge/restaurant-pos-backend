# Restaurant POS & Inventory System

Point-of-sale and inventory management system for restaurant operations.

## Overview

Full-stack POS and inventory management system built for a restaurant to handle daily transactions, track inventory, manage expenses, and generate financial reports. In production since June 2022, processing 20+ daily transactions and automating financial reporting that previously required manual calculation.

Reduced end-of-day profit reconciliation from 1 hour of manual work to under 5 minutes with automated income, profit, and expense tracking.

## Tech Stack

- **Frontend:** React, JavaScript, Tailwind CSS
- **Backend:** Laravel, PHP
- **Database:** MySQL

## Key Features

- **Table management** with active order tracking and customer session handling
- **Order processing** with itemized billing and pricing calculations
- **Inventory tracking** for stock items and external purchases
- **Expense management** with categorization and date-based filtering
- **Automated financial reporting** with custom date range profit and loss statements
- **Visual statistics** with income, profit, and expense charts
- **Bill generation** with itemized breakdowns and totals

## Screenshots

**Landing Page** (active table management and filtering)

<img src="images/landingPage.png" alt="Restaurant POS landing page showing active tables with customer sessions" width="100%">

**Order Management** (itemized order entry with pricing)

<img src="images/ordersPage.png" alt="Order page showing item selection, quantities, pricing, and total calculation" width="100%">

**Statistics Dashboard** (automated profit/loss reporting)

<img src="images/statistics.png" alt="Statistics page showing income, profit, and expense visualization with date range filtering" width="100%">

## Status

In continuous production use since June 2022. Currently processing 20+ daily transactions with automated financial reporting and inventory management.

## Architecture

This application is split into two repositories:

- **Frontend:** React SPA - [restaurant-pos-frontend](https://github.com/KameilJarrouge/restaurant-pos-frontend)
- **Backend:** Laravel REST API - You are here

## License

MIT License
