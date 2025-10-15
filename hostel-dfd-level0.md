# Level 0 Data Flow Diagram - Hostel Room Allocation System

## DFD Overview
This Level 0 DFD shows the main processes, external entities, data stores, and data flows for the hostel room allocation system.

## Mermaid Diagram (for reference)

```mermaid
flowchart TD
    %% External Entities
    Student[👤 Student]
    Admin[👥 Administrator]
    
    %% Main Process (Level 0)
    P1[("🏠<br/>Hostel Room<br/>Allocation<br/>System<br/>(Process 1.0)")]
    
    %% Data Stores
    D1[("📊 D1: User Database")]
    D2[("🏠 D2: Room Database")]
    D3[("📝 D3: Application Database")]
    D4[("🔑 D4: Allocation Database")]
    
    %% Data Flows - Student Interactions
    Student -->|"1.1 Login Credentials"| P1
    P1 -->|"1.2 Authentication Status"| Student
    Student -->|"2.1 Room Application"| P1
    P1 -->|"2.2 Application Confirmation"| Student
    Student -->|"3.1 View Rooms Request"| P1
    P1 -->|"3.2 Available Rooms List"| Student
    Student -->|"4.1 View Allocation Request"| P1
    P1 -->|"4.2 Current Allocation Details"| Student
    
    %% Data Flows - Admin Interactions
    Admin -->|"5.1 Admin Login Credentials"| P1
    P1 -->|"5.2 Admin Authentication Status"| Admin
    Admin -->|"6.1 Manage Rooms Request"| P1
    P1 -->|"6.2 Room Management Interface"| Admin
    Admin -->|"7.1 Review Applications"| P1
    P1 -->|"7.2 Application List"| Admin
    Admin -->|"8.1 Allocation Decision"| P1
    P1 -->|"8.2 Allocation Confirmation"| Admin
    
    %% Data Flows - Database Interactions
    P1 <-->|"9.1 User CRUD Operations<br/>(Create, Read, Update, Delete)"| D1
    P1 <-->|"9.2 Room CRUD Operations<br/>(Create, Read, Update, Delete)"| D2
    P1 <-->|"9.3 Application CRUD Operations<br/>(Create, Read, Update, Delete)"| D3
    P1 <-->|"9.4 Allocation CRUD Operations<br/>(Create, Read, Update, Delete)"| D4
    
    %% Styling
    classDef entity fill:#e1f5fe,stroke:#01579b,stroke-width:2px
    classDef process fill:#f3e5f5,stroke:#4a148c,stroke-width:3px
    classDef datastore fill:#e8f5e8,stroke:#1b5e20,stroke-width:2px
    
    class Student,Admin entity
    class P1 process
    class D1,D2,D3,D4 datastore
```

## DFD Components Explanation

### External Entities
- **Student**: End users who apply for room allocation
- **Administrator**: System administrators who manage rooms and allocations

### Process
- **Process 1.0 - Hostel Room Allocation System**: The main system process that handles all operations

### Data Stores
- **D1: User Database**: Stores user authentication and profile information
- **D2: Room Database**: Stores room details, availability, and specifications
- **D3: Application Database**: Stores student room applications and their status
- **D4: Allocation Database**: Stores room allocation records and assignments

### Key Data Flows

#### Authentication Process
1. **Login Credentials (1.1, 5.1)**: Users provide username/password
2. **Authentication Status (1.2, 5.2)**: System validates and responds with access status

#### Room Management CRUD Operations
- **Create**: Add new rooms, create applications, allocate rooms
- **Read**: View available rooms, check application status, view allocations
- **Update**: Modify room details, update application status, change allocations
- **Delete**: Remove rooms, cancel applications, deallocate rooms

#### Core Business Processes
- **Room Application (2.1-2.2)**: Students submit room requests
- **Room Viewing (3.1-3.2)**: Students browse available rooms
- **Allocation Management (7.1-8.2)**: Admins review and process applications

## Draw.io Implementation Instructions

To recreate this DFD in Draw.io:

1. **External Entities**: Use rectangles with rounded corners
2. **Process**: Use circles or ovals (numbered 1.0)
3. **Data Stores**: Use open rectangles with D1, D2, etc. labels
4. **Data Flows**: Use labeled arrows showing direction and data description

### DFD Symbols Legend
- 🔲 Rectangle = External Entity
- ⭕ Circle/Oval = Process
- ▭ Open Rectangle = Data Store
- → Arrow = Data Flow (labeled with flow name and number)
## 
Detailed DFD Specification for Draw.io

### Step-by-Step Draw.io Creation Guide

#### 1. External Entities (Rectangles)
- **Student** (top-left): Rectangle with "Student" label
- **Administrator** (top-right): Rectangle with "Administrator" label

#### 2. Central Process (Circle)
- **Process 1.0** (center): Large circle labeled "Hostel Room Allocation System" with number "1.0"

#### 3. Data Stores (Open Rectangles)
- **D1** (bottom-left): Open rectangle "D1 | User Database"
- **D2** (bottom-center-left): Open rectangle "D2 | Room Database"  
- **D3** (bottom-center-right): Open rectangle "D3 | Application Database"
- **D4** (bottom-right): Open rectangle "D4 | Allocation Database"

#### 4. Data Flows (Labeled Arrows)

**Student to Process:**
- Arrow: "1.1 Login Credentials"
- Arrow: "2.1 Room Application"
- Arrow: "3.1 View Rooms Request"
- Arrow: "4.1 View Allocation Request"

**Process to Student:**
- Arrow: "1.2 Authentication Status"
- Arrow: "2.2 Application Confirmation"
- Arrow: "3.2 Available Rooms List"
- Arrow: "4.2 Current Allocation Details"

**Administrator to Process:**
- Arrow: "5.1 Admin Login Credentials"
- Arrow: "6.1 Manage Rooms Request"
- Arrow: "7.1 Review Applications"
- Arrow: "8.1 Allocation Decision"

**Process to Administrator:**
- Arrow: "5.2 Admin Authentication Status"
- Arrow: "6.2 Room Management Interface"
- Arrow: "7.2 Application List"
- Arrow: "8.2 Allocation Confirmation"

**Process to/from Data Stores (Bidirectional):**
- Double arrow: "9.1 User CRUD Operations" (Process ↔ D1)
- Double arrow: "9.2 Room CRUD Operations" (Process ↔ D2)
- Double arrow: "9.3 Application CRUD Operations" (Process ↔ D3)
- Double arrow: "9.4 Allocation CRUD Operations" (Process ↔ D4)

### CRUD Operations Detail

#### Create Operations
- **User Registration**: New student/admin account creation
- **Room Creation**: Adding new rooms to the system
- **Application Submission**: Students creating room applications
- **Allocation Assignment**: Creating new room allocations

#### Read Operations
- **Authentication**: Verifying user credentials
- **Room Browsing**: Viewing available rooms and details
- **Application Status**: Checking application progress
- **Allocation Viewing**: Displaying current room assignments

#### Update Operations
- **Profile Updates**: Modifying user information
- **Room Modifications**: Updating room details and availability
- **Application Processing**: Changing application status
- **Allocation Changes**: Modifying room assignments

#### Delete Operations
- **Account Removal**: Deactivating user accounts
- **Room Removal**: Removing rooms from system
- **Application Cancellation**: Withdrawing applications
- **Allocation Termination**: Ending room assignments

### Authentication Process Flow
1. User provides credentials (login/password)
2. System validates against User Database (D1)
3. Authentication status returned to user
4. Successful authentication enables access to system functions
5. Failed authentication blocks system access

### Data Store Relationships
- **D1 (User Database)** ↔ Authentication and user management
- **D2 (Room Database)** ↔ Room availability and specifications
- **D3 (Application Database)** ↔ Student applications and status tracking
- **D4 (Allocation Database)** ↔ Room assignments and allocation history

This Level 0 DFD provides a complete overview of the hostel room allocation system's data flows, showing how users interact with the system and how data moves between processes and storage.
## ASCII D
FD Layout Reference

```
    [Student]                                    [Administrator]
        |                                              |
        | 1.1 Login Credentials                        | 5.1 Admin Login
        | 2.1 Room Application                         | 6.1 Manage Rooms
        | 3.1 View Rooms Request                       | 7.1 Review Applications
        | 4.1 View Allocation Request                  | 8.1 Allocation Decision
        ↓                                              ↓
        |                                              |
        | 1.2 Authentication Status                    | 5.2 Admin Auth Status
        | 2.2 Application Confirmation                 | 6.2 Room Management UI
        | 3.2 Available Rooms List                     | 7.2 Application List
        | 4.2 Current Allocation Details               | 8.2 Allocation Confirmation
        ↑                                              ↑
        |                                              |
        └─────────────────┐              ┌─────────────┘
                          ↓              ↓
                    ┌─────────────────────────────┐
                    │                             │
                    │    Hostel Room Allocation   │
                    │         System              │
                    │        (Process 1.0)        │
                    │                             │
                    └─────────────────────────────┘
                              │
                              │ 9.1-9.4 CRUD Operations
                              ↓
        ┌─────────────────────────────────────────────────────────┐
        │                                                         │
        ↓                 ↓                 ↓                 ↓   │
   [D1: User DB]    [D2: Room DB]    [D3: App DB]    [D4: Alloc DB]
        ↑                 ↑                 ↑                 ↑   │
        │                 │                 │                 │   │
        └─────────────────────────────────────────────────────────┘
```

## Requirements Verification

✅ **Requirement 3.1**: DFD shows User → App → Database flow
- External entities (Student, Administrator) connect to central process
- Process connects to all four data stores (D1-D4)

✅ **Requirement 3.2**: Authentication process included
- Login credentials flows (1.1, 5.1) from users to system
- Authentication status flows (1.2, 5.2) from system to users
- User Database (D1) handles authentication data

✅ **Requirement 3.3**: CRUD operations shown for room management
- Bidirectional flows (9.1-9.4) between process and data stores
- Detailed CRUD operations documented for each data store
- Room management flows (6.1, 6.2) specifically for admin room operations

✅ **Requirement 3.4**: Proper DFD notation and symbols used
- External entities: Rectangles (Student, Administrator)
- Process: Circle/Oval (Process 1.0)
- Data stores: Open rectangles (D1, D2, D3, D4)
- Data flows: Labeled arrows with flow numbers and descriptions

## Next Steps for Draw.io Implementation

1. Open Draw.io (draw.io)
2. Create new diagram
3. Use the layout and specifications provided above
4. Add proper DFD symbols as specified
5. Label all flows with the numbers and descriptions provided
6. Export as PNG file
7. Save the PNG as the deliverable for this task

The DFD is now complete and ready for implementation in Draw.io.