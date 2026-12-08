# Parking Management System

A simple parking management system built with Laravel. This project was developed as a portfolio project to explore Laravel and demonstrate development skills through a practical business workflow.

## 🔗 Live Demo
Link: https://parking-management-2dme.onrender.com

## Demo Accounts

| Role | Email | Password |
|---|---|---|
| Admin | admin@example.com | admin123 |
| Operator | operator1@example.com | operator123 |

## How It Works

Operators can register incoming vehicles and manage their parking sessions. When a vehicle checks out, the system calculates the parking fee based on the pricing rules selected from the session's locked pricing version.

Pricing changes create new versions, allowing existing parking sessions to retain their original rates even when the current pricing rules are updated.

## 📸 Screenshots

Dashboard and Capacity manage
![Dashboard and Capacity manage](Docs/Screenshots/DashboardAndCapacityManage.gif)

Sessions List
![Session List and search, filter, sort](Docs/Screenshots/SessionsListAndSearchSortFilter.gif)

Check In Parking Session
![Check in parking session](Docs/Screenshots/CheckInParkingSession.gif)

Check Out Parking Session
![Check out parking session](Docs/Screenshots/CheckOutParkingSession.gif)

Manage Staff
![Manage staff](Docs/Screenshots/StaffManage.gif)

Manage Pricing Rules
![Manage pricing rules](Docs/Screenshots/PricingRulesManage.gif)

## Features

- User authentication with Admin and Operator roles
- Parking vehicle check-in and checkout
- Parking capacity management
- Flexible parking rates with pricing version history
- Automatic parking fee calculation based on parking duration
- Payment recording (Cash, Card, E-wallet)
- Parking session history with search, filters and sorting
- Staff management

## Tech Stack

- **Backend:** PHP 8.4, Laravel 13
- **Database:** SQLite
- **Frontend:** Blade, Bootstrap 5, JavaScript

## ERD

Database schema showing entities and their relationships.

![ERD](Docs/ParkingManagementSystemERD.jpg)

## Current Scope

This is an MVP built to demonstrate the core parking management workflow. It focuses on session management, pricing logic, database relationships and role-based access.

Some limitations remain, including manual payment confirmation, no individual parking bay tracking and no integration with external payment services.
