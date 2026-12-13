<?php
declare(strict_types=1);

namespace TCM\Core;

final class GrowthGuideCatalog
{
    public const ANALYTICS = '/courses/data-analytics-with-excel-sql-power-bi-python';
    public const ROADMAP = '/learn/data-analyst-roadmap';

    public static function all(): array
    {
        return [
            self::ROADMAP => [
                'title' => 'Data Analyst Roadmap for Beginners',
                'description' => 'Build a beginner data analyst portfolio with Excel, SQL, Power BI and Python. Follow a practical roadmap from messy data to a stakeholder-ready report.',
                'course' => self::ANALYTICS,
                'sections' => [
                    ['Learn the workflow before learning every tool', 'Start with a question such as which product categories had the highest return rate. Define return rate as returned orders divided by completed orders, and record which dates and orders count. Use Excel to inspect the data, SQL to compute metrics and Power BI to explain the results. Use Python when the cleaning steps need to run repeatedly.'],
                    ['Turn one dataset into a portfolio project', 'Use a public dataset or synthetic orders. Document how you handled missing order IDs and duplicates, then show the same headline metric in SQL and your dashboard. Include the dataset source, a data dictionary, screenshots, and one recommendation with a limitation. An interviewer should be able to reproduce your number.'],
                    ['Decide whether to take a course', 'Try one analysis independently. If you can calculate a metric but struggle to explain it, seek project feedback. If you cannot yet clean or summarise the data, compare beginner syllabuses by how they teach spreadsheets and SQL before moving to dashboards.'],
                ],
                'related' => ['/learn/excel-data-cleaning', '/learn/sql-joins-for-data-analysis', '/learn/power-bi-dashboard-project', '/learn/python-data-cleaning'],
            ],
            '/learn/excel-data-cleaning' => [
                'title' => 'Excel Data Cleaning for Beginner Analysts',
                'description' => 'Clean a messy orders spreadsheet in Excel and learn how to validate dates, duplicates and totals before building a dashboard.',
                'course' => self::ANALYTICS,
                'sections' => [
                    ['Keep the original orders sheet intact', 'Create a working copy and turn the rows into a table. Keep order IDs as text so leading zeros survive. Standardise date formats and use TRIM on ordinary spaces in labels. Keep missing delivery dates blank until you know why they are missing.'],
                    ['Find duplicates at the right level', 'Two rows with the same order ID may be separate line items. Check whether order ID plus line number identifies a row. Filter or flag duplicates before removing them. Reconcile the row count and amount totals afterwards.'],
                    ['Practice with a one-page handover', 'Build a pivot table for orders by week. Add a separate checks tab showing input rows, output rows, removed duplicates and invalid dates. Give the workbook to another learner and see whether they can reproduce the weekly total.'],
                ],
                'related' => [self::ROADMAP, '/learn/sql-joins-for-data-analysis'],
            ],
            '/learn/sql-joins-for-data-analysis' => [
                'title' => 'SQL Joins for Data Analysis With an Orders Example',
                'description' => 'Practise INNER JOIN and LEFT JOIN, check for duplicate rows, and build a SQL report that keeps customers with no orders.',
                'course' => self::ANALYTICS,
                'sections' => [
                    ['Decide which rows should survive', 'Use customers as the starting table when the report should include people with no orders. A LEFT JOIN keeps those rows. An INNER JOIN answers a narrower question about customers with matches.'],
                    ['Count orders without losing customers', 'For customers(customer_id) and orders(order_id, customer_id, status), try the query below. Using COUNT(o.order_id) yields zero for unmatched customers. A status filter in WHERE would remove them.', "SELECT c.customer_id, COUNT(o.order_id) AS completed_orders\nFROM customers AS c\nLEFT JOIN orders AS o\n  ON o.customer_id = c.customer_id AND o.status = 'completed'\nGROUP BY c.customer_id;"],
                    ['Check the grain before joining more tables', 'Joining order items can multiply an order by its line count. Aggregate at order level before calculating average order value. Test one customer with two orders, one with no orders, and one whose only order was cancelled.'],
                ],
                'related' => [self::ROADMAP, '/learn/power-bi-dashboard-project'],
            ],
            '/learn/power-bi-dashboard-project' => [
                'title' => 'Power BI Dashboard Project for Beginners',
                'description' => 'Build a sales and returns dashboard in Power BI. Define return rate, model the data and validate your visual totals.',
                'course' => self::ANALYTICS,
                'sections' => [
                    ['Start with a decision the report should support', 'Ask which product categories need investigation for returns. Use one row per order if you want an order-level rate. If you have line items, decide whether the question is about orders, units or revenue before designing measures.'],
                    ['Build the smallest useful report', 'Show order count and return rate, a monthly trend, and a category table with both counts and rates. Compare categories using a minimum order count or visibly flag small samples. Distinguish a period with no orders from one with zero returns.'],
                    ['Validate it before sharing', 'Filter to a single month and compare totals against your SQL or Excel result. Export a screenshot for your portfolio and write down what the data cannot establish. Use public or synthetic data when sharing screenshots.'],
                ],
                'related' => [self::ROADMAP, '/learn/excel-data-cleaning'],
            ],
            '/learn/python-data-cleaning' => [
                'title' => 'Python and pandas Data Cleaning Project',
                'description' => 'Use Python and pandas to clean a CSV, retain rejected records and validate a repeatable workflow for data analysis.',
                'course' => '/courses/data-analysis',
                'sections' => [
                    ['Make the first run reproducible', 'Use a copy of orders.csv with order_id, order_date and amount columns. Load IDs as strings, parse order dates with an explicit format and convert amounts to numeric values. Keep invalid rows for inspection.', "import pandas as pd\n\norders = pd.read_csv('orders.csv', dtype={'order_id': 'string'})\norders['order_date'] = pd.to_datetime(orders['order_date'], format='%Y-%m-%d', errors='coerce')\norders['amount'] = pd.to_numeric(orders['amount'], errors='coerce')\nvalid = orders[['order_id', 'order_date', 'amount']].notna().all(axis=1)\norders.loc[valid].to_csv('clean_orders.csv', index=False)\norders.loc[~valid].to_csv('rejected_orders.csv', index=False)"],
                    ['Test the results', 'Prepare one row with a leading-zero ID, one with a missing amount and one with an invalid date. Check that the ID survives and the rejected file contains the last two records. Compare the count of clean and rejected rows to the original count. Add duplicate rules only after deciding what uniquely identifies an order.'],
                ],
                'related' => [self::ROADMAP, '/learn/excel-data-cleaning'],
            ],
            '/learn/machine-learning-roadmap' => [
                'title' => 'Machine Learning Roadmap for Python Beginners',
                'description' => 'Follow a beginner AI and machine learning path with Python, baseline models, evaluation and a project you can explain.',
                'course' => '/courses/ai-machine-learning-fundamentals',
                'sections' => [
                    ['Run an analysis before training a model', 'Practise reading datasets, working with missing values and plotting patterns in Python. Define a prediction target and write down which information would actually be available at prediction time.'],
                    ['Compare a model with a baseline', 'For a classifier that predicts returns, split the data by order date and test on newer orders. Compare against a baseline that always predicts the most common outcome. Review precision and recall for the less common class and describe the cost of a false alarm.'],
                    ['Show your reasoning in a portfolio', 'Publish the data source, split, baseline, model and two examples of errors. Explain one improvement you would test and what evidence would make you keep it.'],
                ],
                'related' => ['/learn/python-data-cleaning', self::ROADMAP],
            ],
            '/online-data-analytics-course-uk' => [
                'title' => 'Live Online Data Analytics Course for UK Learners',
                'description' => 'Compare live Excel, SQL and Power BI training from the UK, including UK time conversion, support, project work and payment questions.',
                'language' => 'en-GB',
                'market' => 'UK',
                'course' => self::ANALYTICS,
                'sections' => [
                    ['Can I study while working full-time in the UK?', 'Ask for the actual cohort dates and session times before paying. As a conversion example, 8 p.m. IST is 2:30 p.m. GMT or 3:30 p.m. British Summer Time. Check live attendance expectations, teaching language, and arrangements for missed sessions against your working hours.'],
                    ['Compare the course by the work you will produce', 'Look for a project where you clean a spreadsheet, query it with SQL, and present a decision in Power BI. A useful portfolio explains the data source, validation checks and limitations. Ask admissions what feedback is included and when you can receive it.'],
                    ['Confirm fees and transfer requirements', 'Review the current course page for the syllabus and duration. Confirm the final INR amount, international payment instructions, transfer fees and available demo times with admissions.'],
                ],
                'related' => [self::ROADMAP, '/learn/power-bi-dashboard-project'],
            ],
            '/online-data-analytics-course-uae' => [
                'title' => 'Live Online Data Analytics Course for UAE Learners',
                'description' => 'Compare online Excel, SQL and Power BI training from Dubai, Abu Dhabi or Sharjah. Check Gulf Standard Time, business reporting projects and payment.',
                'language' => 'en-AE',
                'market' => 'UAE',
                'course' => self::ANALYTICS,
                'sections' => [
                    ['Check whether the live cohort fits your UAE schedule', 'TCM One teaches remotely from India. As a conversion example, 8 p.m. IST is 6:30 p.m. Gulf Standard Time in Dubai, Abu Dhabi and Sharjah. Ask admissions for actual session days, instruction language and weekend availability before planning around a cohort.'],
                    ['Apply Excel, SQL and Power BI to business reporting', 'For a practice project, combine monthly sales files, use SQL to calculate returns by category and build a trend dashboard for a manager. Include volume alongside return rate so a small category is not mistaken for a widespread issue.'],
                    ['Confirm international payment before enrolling', 'Review the syllabus and current duration on the course page. Ask admissions for demo availability, the final fee payable in INR and any bank or currency-conversion charges you may incur.'],
                ],
                'related' => [self::ROADMAP, '/learn/sql-joins-for-data-analysis'],
            ],
        ];
    }
}
