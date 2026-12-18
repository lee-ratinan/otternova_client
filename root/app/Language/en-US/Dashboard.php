<?php
return [
    'greeting'    => [
        // the dashboard's heading: the viewer's browser picks a bucket by its own clock and day, then one at random
        'morning'   => [
            'Good morning, {0}! Coffee first, dashboard second.',
            'Rise and shine, {0}. Let’s see what’s on the docket.',
        ],
        'afternoon' => [
            'Good afternoon, {0}. Hope your day is going smoothly.',
            'Afternoon, {0}! Ready to tackle the rest of the day?',
        ],
        'evening'   => [
            'Good evening, {0}. Burning the midnight oil, or just wrapping up?',
        ],
        'late'      => [
            'Look who’s up late! What are we working on tonight, {0}?',
        ],
        'monday'    => [
            'Happy Monday, {0}! Deep breaths—you’ve got this.',
        ],
        'friday'    => [
            'Happy Friday, {0}! Let’s wrap this week up in style.',
        ],
        'weekend'   => [
            'Working on a weekend, {0}? Now that’s dedication.',
        ],
        'generic'   => [
            'Welcome back, {0}. Let’s get things done.',
            'Ready to make things happen, {0}?',
            'Let’s crush some goals today, {0}.',
        ],
    ],
    'birthday'    => [
        'title' => 'Happy birthday, {0}!',
        'note'  => 'Wishing you a wonderful day and a great year ahead.',
    ],
    'subtitle'    => 'Here is what is happening at {0} today.',
    'no-business' => 'You are not working in a business yet. Create one to get started.',
    'role'        => ['O' => 'Owner', 'M' => 'Manager', 'E' => 'Staff'],
    'action'      => [
        'create-business' => 'Create a business',
        'new-order'       => 'New order',
        'my-calendar'     => 'My calendar',
        'new-session'     => 'New session',
        'staff'           => 'Staff',
        'revenue'         => 'Revenue report',
        'payroll'         => 'Salary & commission',
    ],
    'widget'      => [
        'revenue'      => 'Revenue',
        'today'        => 'Today',
        'orders'       => 'Orders',
        'traffic'      => 'Website traffic',
        'reviews'      => 'Reviews',
        'subscription' => 'Subscription',
    ],
    'view-all'    => 'View all',
    'loading'     => 'Loading…',
    'load-failed' => 'Could not load this. Please try again.',
    'retry'       => 'Retry',
    'more'        => 'And {0} more',
    'today'       => [
        'bookings'   => 'Bookings',
        'mine'       => 'Mine',
        'all'        => 'All bookings',
        'seats'      => 'Group seats',
        'no-shows'   => 'No-shows',
        'empty'      => 'Nothing is booked today.',
        'empty-mine' => 'You have no bookings today.',
    ],
    'orders'      => [
        'open'             => 'Open',
        'awaiting_payment' => 'Awaiting payment',
        'to_fulfil'        => 'To fulfill',
        'refund_due'       => 'Refunds due',
        'latest'           => 'Latest orders',
        'empty'            => 'No orders yet.',
    ],
    'reviews'     => [
        'pending'      => '{0} waiting for approval',
        'none-pending' => 'No reviews are waiting for approval.',
    ],
    'traffic'     => [
        'period' => 'Last {0} days',
    ],
    'revenue'     => [
        'today'       => 'Today',
        'month'       => 'This month',
        'collected'   => 'Collected this month',
        'outstanding' => 'Outstanding',
        'orders'      => '{0} orders',
        'empty'       => 'No sales this month yet.',
    ],
    'subscription' => [
        'free'        => 'You are on the free plan.',
        'upgrade'     => 'See plans',
        'active'      => 'Active',
        'pending'     => 'Pending',
        'suspended'   => 'Suspended',
        'renews'      => 'Renews on {0}',
        'ends'        => 'Ends on {0}',
        'invoice-due' => 'Invoice {0} of {1} is waiting for payment.',
        'pay'         => 'Pay',
    ],
];
