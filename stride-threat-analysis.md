# STRIDE Threat Analysis - Hostel Room Allocation System

## Overview
This document identifies security threats using the STRIDE methodology and provides attack tree analysis for the hostel room allocation system.

## STRIDE Methodology
STRIDE stands for:
- **S**poofing - Impersonating someone or something else
- **T**ampering - Modifying data or code
- **R**epudiation - Claiming to have not performed an action
- **I**nformation Disclosure - Exposing information to unauthorized individuals
- **D**enial of Service - Denying or degrading service to users
- **E**levation of Privilege - Gaining capabilities without proper authorization

## Identified Threats

### Threat 1: SQL Injection Attack (Tampering)

**Description**: An attacker exploits vulnerable input fields to inject malicious SQL code, potentially gaining unauthorized access to the database and modifying room allocation data.

**STRIDE Category**: Tampering
**Target**: Database queries in room booking and user authentication forms
**Attack Vector**: Malicious SQL code injected through web form inputs

**Impact Assessment**:
- **Confidentiality**: HIGH - Access to all student and room data
- **Integrity**: HIGH - Ability to modify room allocations and user accounts
- **Availability**: MEDIUM - Potential database corruption or deletion
- **Overall Impact**: HIGH

**Likelihood Assessment**: MEDIUM
- Common vulnerability in web applications
- Requires knowledge of SQL and application structure
- Can be automated with tools

### Threat 2: Session Hijacking (Spoofing)

**Description**: An attacker intercepts or steals a legitimate user's session token to impersonate them and gain unauthorized access to their account, potentially booking rooms or accessing sensitive information.

**STRIDE Category**: Spoofing
**Target**: User session management system
**Attack Vector**: Session token theft through network interception or XSS

**Impact Assessment**:
- **Confidentiality**: MEDIUM - Access to individual user's data
- **Integrity**: MEDIUM - Ability to make bookings on behalf of user
- **Availability**: LOW - Limited impact on system availability
- **Overall Impact**: MEDIUM

**Likelihood Assessment**: MEDIUM
- Requires network access or successful XSS attack
- Session tokens may be exposed in unsecured connections
- Common attack vector for web applications

## Threat Summary Table

| Threat | STRIDE Category | Impact Level | Likelihood | Risk Score | Priority |
|--------|----------------|--------------|------------|------------|----------|
| SQL Injection Attack | Tampering | HIGH | MEDIUM | 8/10 | HIGH |
| Session Hijacking | Spoofing | MEDIUM | MEDIUM | 6/10 | MEDIUM |

## Attack Tree Diagram

| Attack ID | Node / Action                                 | Impact | Likelihood | Severity             | Mitigation                                               |
| --------- | --------------------------------------------- | ------ | ---------- | -------------------- | -------------------------------------------------------- |
| A1        | SQL Injection in login form                   | 5      | 3          | **High (15)**        | Prepared statements (PDO), server-side validation        |
| A2        | SQL Injection in room request form            | 4      | 3          | **Medium-High (12)** | Whitelisted input, parameterized queries                 |
| A3        | Exposed DB credentials in repo                | 5      | 2          | **Medium (10)**      | Environment variables, secret management                 |
| A4        | Admin privilege escalation (session fixation) | 5      | 4          | **Critical (20)**    | `session_regenerate_id()`, HttpOnly cookies, role checks |


### SQL Injection Attack Tree

```
                    SQL Injection Attack
                           |
        ┌─────────────────────────────────────┐
        |                                     |
   Exploit Input                        Exploit Search
   Validation Flaws                     Functionality
        |                                     |
   ┌────────────┐                       ┌─────────────┐
   |            |                       |             |
Login Form   Room Booking            Room Search   Admin Panel
   |            |                       |             |
┌──────┐   ┌─────────┐              ┌────────┐   ┌─────────┐
|      |   |         |              |        |   |         |
Username Password  Room ID         Search    Filter   User Mgmt
Field    Field     Field          Query     Options   Functions
   |        |         |              |         |         |
   └────────┼─────────┼──────────────┼─────────┼─────────┘
            |         |              |         |
        ┌───┴─────────┴──────────────┴─────────┴───┐
        |                                         |
    Successful SQL Injection                      |
            |                                     |
    ┌───────┴────────┐                           |
    |                |                           |
Data Extraction  Data Modification               |
    |                |                           |
┌───────┐      ┌─────────────┐                  |
|       |      |             |                  |
Student Admin   Room         User               |
Data    Data    Allocations  Accounts           |
                                                 |
                                            ┌────┴────┐
                                            |         |
                                        Database  System
                                        Corruption Control
```

### Attack Path Analysis

**Primary Attack Paths**:

1. **Login Form Exploitation**
   - Inject SQL in username field: `admin' OR '1'='1' --`
   - Bypass authentication and gain admin access
   - Probability: HIGH, Impact: CRITICAL

2. **Room Booking Form Exploitation**
   - Inject SQL in room ID field: `1; DROP TABLE rooms; --`
   - Modify or delete room allocation data
   - Probability: MEDIUM, Impact: HIGH

3. **Search Functionality Exploitation**
   - Inject SQL in search query: `' UNION SELECT * FROM users --`
   - Extract sensitive user information
   - Probability: MEDIUM, Impact: HIGH

**Defensive Measures**:
- Use prepared statements for all database queries
- Implement input validation and sanitization
- Apply principle of least privilege for database connections
- Regular security testing and code reviews
- Web Application Firewall (WAF) deployment

## Risk Mitigation Recommendations

### For SQL Injection (Priority: HIGH)
1. **Immediate Actions**:
   - Implement prepared statements for all SQL queries
   - Add input validation on all form fields
   - Sanitize user inputs using PHP filter functions

2. **Medium-term Actions**:
   - Deploy Web Application Firewall (WAF)
   - Implement database activity monitoring
   - Regular penetration testing

### For Session Hijacking (Priority: MEDIUM)
1. **Immediate Actions**:
   - Implement HTTPS for all communications
   - Set secure and HttpOnly flags on session cookies
   - Implement session regeneration after login

2. **Medium-term Actions**:
   - Add session timeout mechanisms
   - Implement IP-based session validation
   - Deploy intrusion detection systems

## Conclusion

The identified threats pose significant risks to the hostel room allocation system. SQL injection represents the highest priority threat due to its potential for complete system compromise. Implementing the recommended mitigation strategies will significantly reduce the attack surface and improve the overall security posture of the application.