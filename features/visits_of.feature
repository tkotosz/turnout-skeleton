Feature: Visits of a name
  In order to know who has been here
  As anyone
  I want to see how many times a name has visited, without counting a visit

  Rules:
    - The visits of a name are the visits counted for it: none for a name never seen.
    - Looking does not count: asking is not visiting.
    - A name is 1 to 50 letters, as for a visit. Any other name is refused.

  Scenario: A name never seen has no visits
    When someone asks how many times ada has visited
    Then they are told ada has visited 0 times

  Scenario: The visits counted are told
    Given ada has visited 3 times
    When someone asks how many times ada has visited
    Then they are told ada has visited 3 times

  Scenario: Looking does not count
    Given ada has visited 1 times
    When someone asks how many times ada has visited
    And ada visits
    Then ada is greeted with "Hello, ada! This is your 2nd visit."

  Scenario: A name that is not 1 to 50 letters is refused
    When someone asks how many times "r2d2" has visited
    Then the question is refused: "r2d2" is not a name
