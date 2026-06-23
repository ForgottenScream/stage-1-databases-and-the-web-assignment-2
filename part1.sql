/* ForgottenScream */

/* Task 1 */
SELECT member.name, seminar.title, seminar.seminarDate 
FROM seminar 
INNER JOIN member USING (memberId)  
WHERE seminarDate > "2024-02-10"
ORDER BY seminarDate ASC; 

/* Task 2 */
SELECT COUNT(*), location.locationName 
FROM seminar 
INNER JOIN location USING (lid) 
GROUP BY lid; 

/* Task 3 */
SELECT member.name, member.age, location.address, seminar.title 
FROM ((seminar 
INNER JOIN member ON seminar.memberId = member.memberId) 
INNER JOIN location ON seminar.lid = location.lid) 
WHERE seminar.memberId = 'p2432';


