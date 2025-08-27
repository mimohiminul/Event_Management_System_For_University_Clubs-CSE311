
-- Create database
CREATE DATABASE IF NOT EXISTS event_club_db;
USE event_club_db;

-- Student table
CREATE TABLE Student (
    StudentID INT PRIMARY KEY,
    FirstName VARCHAR(50),
    LastName VARCHAR(50),
    DateOfBirth DATE,
    Email VARCHAR(100) UNIQUE,
    Department VARCHAR(100)
);

-- StudentPhone table (multivalued)
CREATE TABLE StudentPhone (
    StudentID INT,
    Phone VARCHAR(20),
    PRIMARY KEY (StudentID, Phone),
    FOREIGN KEY (StudentID) REFERENCES Student(StudentID)
);

-- Club table
CREATE TABLE Club (
    ClubID INT PRIMARY KEY,
    ClubName VARCHAR(100),
    Description TEXT,
    FoundedYear INT
);

-- FacultyAdvisor table
CREATE TABLE FacultyAdvisor (
    AdvisorID INT PRIMARY KEY,
    Name VARCHAR(100),
    Email VARCHAR(100),
    Department VARCHAR(100)
);

-- Supervision relationship between FacultyAdvisor and Club
CREATE TABLE Supervision (
    AdvisorID INT,
    ClubID INT,
    StartDate DATE,
    EndDate DATE,
    PRIMARY KEY (AdvisorID, ClubID),
    FOREIGN KEY (AdvisorID) REFERENCES FacultyAdvisor(AdvisorID),
    FOREIGN KEY (ClubID) REFERENCES Club(ClubID)
);

-- Venue table
CREATE TABLE Venue (
    VenueID INT PRIMARY KEY,
    VenueName VARCHAR(100),
    Location VARCHAR(200)
);

-- Event table
CREATE TABLE Event (
    EventID INT PRIMARY KEY,
    EventName VARCHAR(100),
    Description TEXT,
    Date DATE,
    Time TIME,
    Budget DECIMAL(10, 2),
    Category VARCHAR(100),
    ClubID INT,
    VenueID INT,
    FOREIGN KEY (ClubID) REFERENCES Club(ClubID),
    FOREIGN KEY (VenueID) REFERENCES Venue(VenueID)
);

-- Sponsor table
CREATE TABLE Sponsor (
    SponsorID INT PRIMARY KEY,
    SponsorName VARCHAR(100),
    ContactName VARCHAR(100),
    Phone VARCHAR(20),
    Email VARCHAR(100)
);

-- Ternary relationship: Club-Sponsor-Event
CREATE TABLE ClubSponsorEvent (
    ClubID INT,
    SponsorID INT,
    EventID INT,
    ContributionAmount DECIMAL(10, 2),
    PRIMARY KEY (ClubID, SponsorID, EventID),
    FOREIGN KEY (ClubID) REFERENCES Club(ClubID),
    FOREIGN KEY (SponsorID) REFERENCES Sponsor(SponsorID),
    FOREIGN KEY (EventID) REFERENCES Event(EventID)
);

-- EventMember table
CREATE TABLE EventMember (
    EventMemberID INT PRIMARY KEY,
    StudentID INT,
    EventID INT,
    Role VARCHAR(50),
    JoinDate DATE,
    Status VARCHAR(50),
    FOREIGN KEY (StudentID) REFERENCES Student(StudentID),
    FOREIGN KEY (EventID) REFERENCES Event(EventID)
);

-- VolunteerTask table (weak entity, depends on EventMember)
CREATE TABLE VolunteerTask (
    TaskID INT PRIMARY KEY,
    TaskName VARCHAR(100),
    Description TEXT,
    EventMemberID INT,
    FOREIGN KEY (EventMemberID) REFERENCES EventMember(EventMemberID)
);

-- Feedback table
CREATE TABLE Feedback (
    FeedbackID INT PRIMARY KEY,
    StudentID INT,
    EventID INT,
    Comment TEXT,
    Rating INT,
    Date DATE,
    FOREIGN KEY (StudentID) REFERENCES Student(StudentID),
    FOREIGN KEY (EventID) REFERENCES Event(EventID)
);
