<?php

namespace Database\Seeders;

use App\Models\Blog;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample blog posts with real content
        $blogs = [
            [
                'title' => 'Understanding API Development: REST vs GraphQL',
                'excerpt' => 'Compare REST and GraphQL APIs to understand which approach is best for your next project and when to use each one.',
                'content' => '<p>API development is a crucial aspect of modern web development, and choosing between REST and GraphQL can significantly impact your project\'s success. Both approaches have their strengths and use cases.</p>

<h2>REST APIs</h2>
<p>REST (Representational State Transfer) is a traditional approach to API design that uses HTTP methods to perform operations on resources.</p>

<h3>Advantages of REST:</h3>
<ul>
<li>Simple and easy to understand</li>
<li>Wide adoption and extensive documentation</li>
<li>Good caching capabilities</li>
<li>Stateless design</li>
</ul>

<h3>Disadvantages of REST:</h3>
<ul>
<li>Over-fetching and under-fetching of data</li>
<li>Multiple endpoints for different data requirements</li>
<li>Versioning can be complex</li>
</ul>

<h2>GraphQL APIs</h2>
<p>GraphQL is a query language and runtime for APIs that allows clients to request exactly the data they need.</p>

<h3>Advantages of GraphQL:</h3>
<ul>
<li>Single endpoint for all operations</li>
<li>No over-fetching or under-fetching</li>
<li>Strong typing system</li>
<li>Real-time updates with subscriptions</li>
</ul>

<h3>Disadvantages of GraphQL:</h3>
<ul>
<li>Steeper learning curve</li>
<li>Complex caching strategies</li>
<li>Potential for N+1 query problems</li>
</ul>

<h2>When to Use Each</h2>
<p><strong>Use REST when:</strong></p>
<ul>
<li>Building simple CRUD applications</li>
<li>Working with teams new to APIs</li>
<li>Need simple caching strategies</li>
<li>Building public APIs with wide adoption</li>
</ul>

<p><strong>Use GraphQL when:</strong></p>
<ul>
<li>Building complex applications with varied data requirements</li>
<li>Need real-time updates</li>
<li>Working with mobile applications</li>
<li>Building internal APIs with controlled clients</li>
</ul>

<p>Both REST and GraphQL are valid approaches to API development. The choice depends on your specific requirements, team expertise, and project constraints.</p>',
                'featured_image' => 'https://images.unsplash.com/photo-1518709268805-4e9042af2176?w=800&h=600&fit=crop',
                'author' => 'David Kim',
                'status' => 'published',
                'published_at' => now()->subDays(28),
            ],
            [
                'title' => 'Getting Started with Docker: Containerization for Developers',
                'excerpt' => 'Learn the basics of Docker and how containerization can streamline your development workflow and deployment process.',
                'content' => '<p>Docker has revolutionized how developers build, ship, and run applications. Containerization provides consistency across different environments and simplifies the deployment process.</p>

<h2>What is Docker?</h2>
<p>Docker is a platform for developing, shipping, and running applications in containers. Containers are lightweight, portable, and self-contained units that include everything needed to run an application.</p>

<h2>Benefits of Docker</h2>
<p>1. <strong>Consistency:</strong> Applications run the same way in development, staging, and production.<br>
2. <strong>Isolation:</strong> Each container runs in its own isolated environment.<br>
3. <strong>Portability:</strong> Containers can run on any system that supports Docker.<br>
4. <strong>Efficiency:</strong> Containers share the host OS kernel, making them lightweight.<br>
5. <strong>Scalability:</strong> Easy to scale applications horizontally.</p>

<h2>Docker Basics</h2>
<p><strong>Dockerfile:</strong> A text file containing instructions to build a Docker image.</p>
<pre><code>FROM node:16
WORKDIR /app
COPY package*.json ./
RUN npm install
COPY . .
EXPOSE 3000
CMD ["npm", "start"]</code></pre>

<p><strong>Docker Compose:</strong> A tool for defining and running multi-container applications.</p>
<pre><code>version: \'3.8\'
services:
  web:
    build: .
    ports:
      - "3000:3000"
  db:
    image: postgres:13
    environment:
      POSTGRES_DB: myapp</code></pre>

<h2>Common Docker Commands</h2>
<ul>
<li><code>docker build -t myapp .</code> - Build an image</li>
<li><code>docker run -p 3000:3000 myapp</code> - Run a container</li>
<li><code>docker ps</code> - List running containers</li>
<li><code>docker stop &lt;container_id&gt;</code> - Stop a container</li>
<li><code>docker-compose up</code> - Start services defined in docker-compose.yml</li>
</ul>

<h2>Best Practices</h2>
<p>1. Use multi-stage builds to reduce image size<br>
2. Don\'t run containers as root<br>
3. Use specific version tags instead of latest<br>
4. Optimize your Dockerfile for caching<br>
5. Use .dockerignore to exclude unnecessary files</p>

<p>Docker is an essential tool for modern development workflows, making it easier to build, test, and deploy applications consistently across different environments.</p>',
                'featured_image' => 'https://images.unsplash.com/photo-1551650975-87deedd944c3?w=800&h=600&fit=crop',
                'author' => 'Lisa Wang',
                'status' => 'published',
                'published_at' => now()->subDays(35),
            ],
            [
                'title' => 'JavaScript ES6+ Features Every Developer Should Know',
                'excerpt' => 'Explore the most important ES6+ features that have revolutionized JavaScript development and how to use them effectively.',
                'content' => '<p>JavaScript ES6 (ECMAScript 2015) and subsequent versions have introduced powerful features that have transformed how we write JavaScript code. Understanding these features is essential for modern web development.</p>

<h2>1. Arrow Functions</h2>
<p>Arrow functions provide a more concise syntax for writing functions. They also have lexical this binding, which solves many issues with the traditional function keyword.</p>
<pre><code>Traditional function
function add(a, b) {
    return a + b;
}

Arrow function
const add = (a, b) => a + b;</code></pre>

<h2>2. Template Literals</h2>
<p>Template literals allow you to embed expressions in strings using backticks and ${} syntax.</p>
<pre><code>const name = "John";
const greeting = `Hello, ${name}! Welcome to our website.`;</code></pre>

<h2>3. Destructuring</h2>
<p>Destructuring allows you to extract values from objects and arrays into distinct variables.</p>
<pre><code>Object destructuring
const { title, author, year } = book;

Array destructuring
const [first, second, ...rest] = array;</code></pre>

<h2>4. Spread and Rest Operators</h2>
<p>The spread operator (...) allows you to expand arrays and objects, while the rest operator collects multiple elements into an array.</p>
<pre><code>Spread operator
const combined = [...array1, ...array2];

Rest operator
function sum(...numbers) {
    return numbers.reduce((total, num) => total + num, 0);
}</code></pre>

<h2>5. Classes</h2>
<p>ES6 introduced class syntax, making object-oriented programming in JavaScript more familiar to developers from other languages.</p>
<pre><code>class User {
    constructor(name, email) {
        this.name = name;
        this.email = email;
    }
    
    getInfo() {
        return `${this.name} (${this.email})`;
    }
}</code></pre>

<h2>6. Modules</h2>
<p>ES6 modules provide a standardized way to organize and share code between files.</p>
<pre><code>Exporting
export const helper = () => { /* ... */ };
export default class MyClass { /* ... */ }

Importing
import { helper } from \'./utils.js\';
import MyClass from \'./MyClass.js\';</code></pre>

<h2>7. Promises and Async/Await</h2>
<p>Promises and async/await provide better ways to handle asynchronous operations.</p>
<pre><code>Using async/await
async function fetchUser(id) {
    try {
        const response = await fetch(\`/api/users/\${id}\`);
        const user = await response.json();
        return user;
    } catch (error) {
        console.error(\'Error fetching user:\', error);
    }
}</code></pre>

<p>These ES6+ features have made JavaScript more powerful and expressive, enabling developers to write cleaner, more maintainable code.</p>',
                'featured_image' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=800&h=600&fit=crop',
                'author' => 'Alex Thompson',
                'status' => 'published',
                'published_at' => now()->subDays(8),
            ],
            [
                'title' => 'CSS Grid vs Flexbox: When to Use Each',
                'excerpt' => 'Learn the differences between CSS Grid and Flexbox, and understand when to use each layout system for optimal web design.',
                'content' => '<p>CSS Grid and Flexbox are two powerful layout systems in CSS, each with their own strengths and use cases. Understanding when to use each can significantly improve your web design workflow.</p>

<h2>CSS Flexbox</h2>
<p>Flexbox is designed for one-dimensional layouts, either in rows or columns. It\'s perfect for components that need to be aligned in a single direction.</p>

<h3>When to Use Flexbox:</h3>
<ul>
<li>Navigation menus</li>
<li>Card layouts</li>
<li>Form layouts</li>
<li>Centering content</li>
<li>Responsive design for single-axis layouts</li>
</ul>

<h3>Flexbox Example:</h3>
<pre><code>.container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
}</code></pre>

<h2>CSS Grid</h2>
<p>CSS Grid is designed for two-dimensional layouts, allowing you to create complex layouts with both rows and columns simultaneously.</p>

<h3>When to Use CSS Grid:</h3>
<ul>
<li>Page layouts</li>
<li>Photo galleries</li>
<li>Dashboard layouts</li>
<li>Complex form layouts</li>
<li>Any layout that needs both row and column control</li>
</ul>

<h3>Grid Example:</h3>
<pre><code>.container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    grid-gap: 20px;
}</code></pre>

<h2>Key Differences</h2>
<table>
<tr>
<th>Feature</th>
<th>Flexbox</th>
<th>CSS Grid</th>
</tr>
<tr>
<td>Dimension</td>
<td>One-dimensional</td>
<td>Two-dimensional</td>
</tr>
<tr>
<td>Use Case</td>
<td>Component layouts</td>
<td>Page layouts</td>
</tr>
<tr>
<td>Alignment</td>
<td>Single axis</td>
<td>Both axes</td>
</tr>
<tr>
<td>Complexity</td>
<td>Simpler</td>
<td>More complex</td>
</tr>
</table>

<h2>Combining Both</h2>
<p>You can use both Flexbox and Grid together. Use Grid for the overall page layout and Flexbox for individual components within those grid areas.</p>

<pre><code>.page-layout {
    display: grid;
    grid-template-areas: "header header" "sidebar main" "footer footer";
}

.sidebar {
    display: flex;
    flex-direction: column;
    gap: 10px;
}</code></pre>

<h2>Best Practices</h2>
<p>1. Use Flexbox for components that flow in one direction<br>
2. Use Grid for overall page layouts<br>
3. Don\'t be afraid to combine both<br>
4. Consider browser support for your target audience<br>
5. Test your layouts across different screen sizes</p>

<p>Both CSS Grid and Flexbox are essential tools for modern web development. Choose the right tool for your specific layout needs.</p>',
                'featured_image' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=800&h=600&fit=crop',
                'author' => 'Maria Garcia',
                'status' => 'published',
                'published_at' => now()->subDays(15),
            ],
            [
                'title' => 'Introduction to React Hooks: A Complete Guide',
                'excerpt' => 'Master React Hooks and learn how to use useState, useEffect, and other hooks to build modern React applications.',
                'content' => '<p>React Hooks were introduced in React 16.8 to allow functional components to use state and other React features without writing class components. They have revolutionized how we write React applications.</p>

<h2>What are React Hooks?</h2>
<p>Hooks are functions that allow you to "hook into" React state and lifecycle features from function components. They let you use state and other React features without writing a class.</p>

<h2>useState Hook</h2>
<p>The useState hook is the most basic hook that allows functional components to manage state.</p>

<pre><code>import React, { useState } from \'react\';

function Counter() {
    const [count, setCount] = useState(0);
    
    return (
        <div>
            <p>Count: {count}</p>
            <button onClick={() => setCount(count + 1)}>
                Increment
            </button>
        </div>
    );
}</code></pre>

<h2>useEffect Hook</h2>
<p>The useEffect hook lets you perform side effects in function components. It serves the same purpose as componentDidMount, componentDidUpdate, and componentWillUnmount combined.</p>

<pre><code>import React, { useState, useEffect } from \'react\';

function UserProfile({ userId }) {
    const [user, setUser] = useState(null);
    const [loading, setLoading] = useState(true);
    
    useEffect(() => {
        async function fetchUser() {
            try {
                const response = await fetch(`/api/users/${userId}`);
                const userData = await response.json();
                setUser(userData);
            } catch (error) {
                console.error(\'Error fetching user:\', error);
            } finally {
                setLoading(false);
            }
        }
        
        fetchUser();
    }, [userId]); // Dependency array
    
    if (loading) return <div>Loading...</div>;
    if (!user) return <div>User not found</div>;
    
    return (
        <div>
            <h2>{user.name}</h2>
            <p>{user.email}</p>
        </div>
    );
}</code></pre>

<h2>useContext Hook</h2>
<p>The useContext hook allows you to consume React context without nesting components.</p>

<pre><code>import React, { createContext, useContext } from \'react\';

const ThemeContext = createContext();

function ThemedButton() {
    const theme = useContext(ThemeContext);
    
    return (
        <button style={{ background: theme.background, color: theme.text }}>
            Themed Button
        </button>
    );
}</code></pre>

<h2>Custom Hooks</h2>
<p>You can create your own hooks to extract component logic into reusable functions.</p>

<pre><code>function useLocalStorage(key, initialValue) {
    const [storedValue, setStoredValue] = useState(() => {
        try {
            const item = window.localStorage.getItem(key);
            return item ? JSON.parse(item) : initialValue;
        } catch (error) {
            return initialValue;
        }
    });
    
    const setValue = value => {
        try {
            setStoredValue(value);
            window.localStorage.setItem(key, JSON.stringify(value));
        } catch (error) {
            console.error(error);
        }
    };
    
    return [storedValue, setValue];
}</code></pre>

<h2>Rules of Hooks</h2>
<p>1. Only call hooks at the top level of your function component<br>
2. Don\'t call hooks inside loops, conditions, or nested functions<br>
3. Only call hooks from React function components or custom hooks</p>

<h2>Common Hooks</h2>
<ul>
<li><strong>useState:</strong> Manage component state</li>
<li><strong>useEffect:</strong> Handle side effects</li>
<li><strong>useContext:</strong> Consume React context</li>
<li><strong>useReducer:</strong> Manage complex state logic</li>
<li><strong>useCallback:</strong> Memoize functions</li>
<li><strong>useMemo:</strong> Memoize values</li>
<li><strong>useRef:</strong> Access DOM elements</li>
</ul>

<p>React Hooks have made functional components more powerful and have become the preferred way to write React applications.</p>',
                'featured_image' => 'https://images.unsplash.com/photo-1518186285589-2f7649de83e0?w=800&h=600&fit=crop',
                'author' => 'James Wilson',
                'status' => 'published',
                'published_at' => now()->subDays(22),
            ],
            [
                'title' => 'Database Design Principles for Web Applications',
                'excerpt' => 'Learn essential database design principles that will help you create efficient, scalable, and maintainable database structures.',
                'content' => '<p>Good database design is crucial for the performance, scalability, and maintainability of web applications. Understanding database design principles helps you create efficient and robust database structures.</p>

<h2>1. Normalization</h2>
<p>Normalization is the process of organizing data to reduce redundancy and improve data integrity. The goal is to eliminate data anomalies and ensure data consistency.</p>

<h3>First Normal Form (1NF):</h3>
<ul>
<li>Each table cell should contain a single value</li>
<li>Each record needs to be unique</li>
<li>No repeating groups or arrays</li>
</ul>

<h3>Second Normal Form (2NF):</h3>
<ul>
<li>Must be in 1NF</li>
<li>All non-key attributes must be fully dependent on the primary key</li>
<li>No partial dependencies</li>
</ul>

<h3>Third Normal Form (3NF):</h3>
<ul>
<li>Must be in 2NF</li>
<li>No transitive dependencies</li>
<li>Non-key attributes should not depend on other non-key attributes</li>
</ul>

<h2>2. Primary Keys and Foreign Keys</h2>
<p>Primary keys uniquely identify each record in a table, while foreign keys establish relationships between tables.</p>

<pre><code>Users table
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

Posts table with foreign key
CREATE TABLE posts (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    content TEXT,
    user_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);</code></pre>

<h2>3. Indexing Strategies</h2>
<p>Proper indexing is essential for query performance, especially for large datasets.</p>

<h3>When to Create Indexes:</h3>
<ul>
<li>Primary keys (automatically indexed)</li>
<li>Foreign keys</li>
<li>Columns used in WHERE clauses</li>
<li>Columns used in ORDER BY</li>
<li>Columns used in JOIN conditions</li>
</ul>

<h3>Index Types:</h3>
<ul>
<li><strong>B-tree indexes:</strong> Most common, good for equality and range queries</li>
<li><strong>Hash indexes:</strong> Good for equality queries only</li>
<li><strong>Full-text indexes:</strong> For text search functionality</li>
</ul>

<h2>4. Data Types and Constraints</h2>
<p>Choose appropriate data types and use constraints to maintain data integrity.</p>

<h3>Common Data Types:</h3>
<ul>
<li><strong>INTEGER:</strong> For whole numbers</li>
<li><strong>VARCHAR:</strong> For variable-length strings</li>
<li><strong>TEXT:</strong> For long text content</li>
<li><strong>DECIMAL:</strong> For precise decimal numbers</li>
<li><strong>DATETIME:</strong> For date and time values</li>
</ul>

<h3>Constraints:</h3>
<ul>
<li><strong>NOT NULL:</strong> Ensures column cannot be empty</li>
<li><strong>UNIQUE:</strong> Ensures no duplicate values</li>
<li><strong>CHECK:</strong> Ensures values meet specific conditions</li>
<li><strong>DEFAULT:</strong> Provides default values</li>
</ul>

<h2>5. Relationships</h2>
<p>Understanding different types of relationships helps in designing effective database structures.</p>

<h3>One-to-One:</h3>
<p>Each record in one table relates to exactly one record in another table.</p>

<h3>One-to-Many:</h3>
<p>Each record in one table can relate to multiple records in another table.</p>

<h3>Many-to-Many:</h3>
<p>Records in both tables can relate to multiple records in the other table.</p>

<h2>6. Performance Considerations</h2>
<p>Design your database with performance in mind from the start.</p>

<ul>
<li>Use appropriate data types</li>
<li>Create indexes on frequently queried columns</li>
<li>Avoid over-normalization</li>
<li>Consider denormalization for read-heavy applications</li>
<li>Use connection pooling</li>
<li>Implement proper caching strategies</li>
</ul>

<h2>7. Security Best Practices</h2>
<p>Database security is crucial for protecting sensitive data.</p>

<ul>
<li>Use parameterized queries to prevent SQL injection</li>
<li>Implement proper access controls</li>
<li>Encrypt sensitive data</li>
<li>Regularly backup your database</li>
<li>Use strong passwords for database accounts</li>
<li>Keep database software updated</li>
</ul>

<p>Good database design is fundamental to building robust and scalable web applications. Take the time to plan your database structure carefully.</p>',
                'featured_image' => 'https://images.unsplash.com/photo-1551434678-e076c223a692?w=800&h=600&fit=crop',
                'author' => 'Rachel Brown',
                'status' => 'published',
                'published_at' => now()->subDays(30),
            ],
        ];

        foreach ($blogs as $blogData) {
            Blog::create($blogData);
        }

        $this->command->info('Blog posts seeded successfully!');
    }
} 