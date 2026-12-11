Feature: Visits
  In order to feel welcome
  As a visitor
  I want to be greeted by my name and told how many times I have been here

  Rules:
    - Each visit is counted, per name. The greeting says which visit it is: the 1st, the 2nd, the
      3rd, the 4th, and so on.
    - A name is 1 to 50 letters. Any other name is refused, and no visit is counted.

  Scenario: A first visit
    When ada visits
    Then ada is greeted with "Hello, ada! This is your 1st visit."

  Scenario: Each visit is counted
    Given ada has visited 2 times
    When ada visits
    Then ada is greeted with "Hello, ada! This is your 3rd visit."

  Scenario: Visits are counted per name
    Given ada has visited 2 times
    When alan visits
    Then alan is greeted with "Hello, alan! This is your 1st visit."

  Scenario Outline: A name that is not 1 to 50 letters is refused
    When "<name>" visits
    Then the visit is refused: "<name>" is not a name
    And no visit is counted for "<name>"

    Examples:
      | name         |
      | ada lovelace |
      | r2d2         |
