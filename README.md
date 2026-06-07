# Answers to Technical Questions

## 1. How long did you spend on the coding test? What would you add to your solution if you had more time?

### Time Spent
I spent **4 days** on this coding test, focusing on creating a robust and maintainable solution.

### What I Would Add with More Time

**Performance & Optimization:**
- Implement image lazy loading with Intersection Observer API for faster page load times
- Add caching mechanism using browser localStorage for frequently accessed slider data
- Optimize CSS animations using CSS transforms and will-change properties
- Minify and bundle assets for production deployment

**User Experience Enhancements:**
- Add smooth transitions and animations between tab/accordion state changes
- Implement keyboard navigation (arrow keys, Enter/Escape) for accessibility
- Add touch gestures (swipe) for mobile slider navigation
- Create loading states and skeleton screens while fetching data from the backend
- Implement image preloading for upcoming slides to avoid lag

**Code Quality & Testing:**
- Add unit tests using Jest for JavaScript functions
- Create PHP unit tests for CRUD operations
- Implement error handling with user-friendly error messages
- Add input validation and sanitization on both client and server side
- Create comprehensive documentation and API endpoint specifications

**Feature Additions:**
- Add search/filter functionality to quickly find specific tabs
- Implement favorites/bookmarks feature with localStorage persistence
- Add pagination for large datasets
- Create an admin panel with better UI for managing content
- Add analytics tracking to understand user behavior
- Implement responsive breakpoints for tablet view (currently only mobile/desktop)

**Code Organization:**
- Refactor JavaScript into modular, reusable components
- Implement proper separation of concerns in PHP (Model-View-Controller pattern)
- Use AJAX properly with error handling and loading states
- Add proper environment configuration management

---

## 2. How would you track down a performance issue in production?

### Systematic Approach to Performance Issue Tracking

**1. Identify & Monitor:**
- Use browser DevTools (Chrome/Firefox) to analyze Network, Performance, and Console tabs
- Check Application Performance Monitoring (APM) tools like New Relic, Datadog, or Google Analytics
- Monitor server logs and database query logs for slow queries
- Set up real-time alerts for key performance metrics

**2. Gather Data:**
- Collect user reports and error logs
- Analyze Core Web Vitals (Largest Contentful Paint, Cumulative Layout Shift, First Input Delay)
- Review database query execution times
- Check server resource usage (CPU, memory, disk I/O)

**3. Isolate the Problem:**
- Use Chrome DevTools Performance tab to record and analyze runtime performance
- Check the network waterfall to identify slow API calls or asset loads
- Profile JavaScript execution with DevTools profiler
- Use MySQL EXPLAIN command to analyze query performance
- Test with different data sizes to identify scaling issues

**4. Common Areas to Check:**
- **Frontend:** Unoptimized images, large JavaScript bundles, synchronous operations, excessive DOM manipulation
- **Backend:** Inefficient database queries, missing indexes, memory leaks, improper caching
- **Network:** Large file sizes, uncompressed responses, too many HTTP requests
- **Database:** Missing indexes, N+1 queries, table locks, connection pool exhaustion

**5. Test & Verify:**
- Create a test environment that replicates production data
- Implement fixes incrementally
- A/B test changes to measure impact
- Monitor metrics before and after fixes

**6. Prevent Future Issues:**
- Implement continuous performance monitoring
- Set up performance budgets in build process
- Conduct regular code reviews focusing on performance
- Load test before major releases

**Personal Experience:**
I have optimized frontend performance by identifying unnecessary API calls, implementing proper caching strategies, and lazy loading images. I've debugged database performance issues by adding proper indexes and rewriting inefficient queries using EXPLAIN analysis.

---

## 3. Please describe yourself using JSON

```json
{
  "developer": {
    "name": "Vaibhavi",
    "role": "Full Stack Developer",
    "location": "Mumbai, India",
    "education": {
      "degree": "Master of Computer Applications (MCA)",
      "university": "VJTI Mumbai",
      "status": "Recent Graduate"
    },
    "technical_skills": {
      "frontend": ["React.js", "HTML5", "CSS3", "jQuery", "Bootstrap"],
      "backend": ["Node.js", "PHP", "Django", "Python"],
      "database": ["MySQL", "MongoDB", "PostgreSQL", "Supabase"],
      "tools_and_platforms": ["Docker", "Git", "Vercel", "Redux", "AJAX"],
      "other": ["RESTful APIs", "Authentication Systems", "Payment Integration (Razorpay)"]
    },
    "core_competencies": [
      "Full-stack web application development",
      "Database design and optimization",
      "CRUD operations",
      "Responsive design",
      "API integration",
      "Problem-solving and debugging"
    ],
    "professional_background": {
      "internships": [
        {
          "company": "Preparo Analytics",
          "role": "Developer",
          "project": "Django-based Faculty Recruitment Portal"
        }
      ],
      "freelance_experience": [
        {
          "client": "The Grand Vishwanath Hotel, Lonar",
          "project": "Hotel Management System",
          "tech_stack": "React, Supabase, Node.js"
        }
      ]
    },
    "work_style": {
      "approach": "systematic and detail-oriented",
      "learning_style": "hands-on, problem-based learning",
      "collaboration": "Team player, open to feedback",
      "values": ["Code quality", "User experience", "Continuous improvement", "Reliability"]
    },
    "career_goals": {
      "current_objective": "Secure first full-time software development role",
      "interested_in": ["Startups", "Product-based companies", "Technical challenges"],
      "willing_to_work": ["Remote", "Mumbai", "Pune", "Bengaluru"]
    },
    "additional_qualities": [
      "Quick learner",
      "Debugger with strong problem-solving skills",
      "Passionate about clean code",
      "Committed to delivering quality solutions"
    ]
  }
}
```

---

**Submission Date:** 7 June 2026  
**Assignment:** WPoets Full Stack Developer Test
