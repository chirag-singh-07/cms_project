const MOCK_DATA = {
    users: [
        {
            id: 'u1',
            name: 'John Student',
            role: 'student',
            email: 'student@college.edu',
            password: '123', // Simplified for mock
            department: 'Computer Science'
        },
        {
            id: 'u2',
            name: 'Sarah Teacher',
            role: 'teacher',
            email: 'teacher@college.edu',
            password: '123',
            department: 'Mathematics'
        },
        {
            id: 'u3',
            name: 'Admin User',
            role: 'admin',
            email: 'admin@college.edu',
            password: '123'
        }
    ],
    complaints: [
        {
            id: 'c1',
            userId: 'u1',
            userRole: 'student',
            userName: 'John Student',
            title: 'Projector not working in Lab 3',
            description: 'The projector in Lab 3 has been flickering and creates noise. It makes it hard to follow the practical sessions.',
            category: 'Infrastructure',
            priority: 'High',
            status: 'Submitted',
            isAnonymous: false,
            upvotes: 12,
            date: '2023-10-25',
            timeline: [
                { status: 'Submitted', date: '2023-10-25', note: 'Complaint filed.' }
            ]
        },
        {
            id: 'c2',
            userId: 'u1',
            userRole: 'student',
            userName: 'John Student',
            title: 'Canteen food quality improvement',
            description: 'The food served in the main canteen has been consistently cold and lacks variety. We need better nutritional options.',
            category: 'Canteen',
            priority: 'Medium',
            status: 'Resolved',
            isAnonymous: false,
            upvotes: 45,
            date: '2023-10-20',
            timeline: [
                { status: 'Submitted', date: '2023-10-20', note: 'Complaint filed.' },
                { status: 'Resolved', date: '2023-10-21', note: 'Canteen manager notified.' }
            ]
        },
        {
            id: 'c3',
            userId: 'u2',
            userRole: 'teacher',
            userName: 'Sarah Teacher',
            title: 'Need for more research journals',
            description: 'The library database for ACM and IEEE needs an update. Many recent publications are not accessible.',
            category: 'Library',
            priority: 'Medium',
            status: 'In Review',
            isAnonymous: true,
            upvotes: 28,
            date: '2023-10-28',
            timeline: [
                { status: 'Submitted', date: '2023-10-28', note: 'Suggestion submitted.' },
                { status: 'In Review', date: '2023-10-29', note: 'Library committee is reviewing the subscription costs.' }
            ]
        },
        {
            id: 'c4',
            userId: 'u1',
            userRole: 'student',
            userName: 'John Student',
            title: 'Wifi connectivity in Block B',
            description: 'The Wifi in the 2nd-floor study area of Block B is extremely slow and disconnects frequently.',
            category: 'Infrastructure',
            priority: 'Medium',
            status: 'Action Taken',
            isAnonymous: true,
            upvotes: 89,
            date: '2023-10-30',
            timeline: [
                { status: 'Submitted', date: '2023-10-30', note: 'Issue reported.' },
                { status: 'Action Taken', date: '2023-11-01', note: 'IT team is installing a new router.' }
            ]
        }
    ]
};

// Initialize localStorage if empty
if (!localStorage.getItem('cms_users')) {
    localStorage.setItem('cms_users', JSON.stringify(MOCK_DATA.users));
}
if (!localStorage.getItem('cms_complaints')) {
    localStorage.setItem('cms_complaints', JSON.stringify(MOCK_DATA.complaints));
}
