@tool @tool_chinsert
Feature: Basic tests for Chat Insertion

  @javascript
  Scenario: Plugin tool_chinsert appears in the list of installed additional plugins
    Given I log in as "admin"
    When I navigate to "Plugins > Plugins overview" in site administration
    And I follow "Additional plugins"
    Then I should see "Chat Insertion"
    And I should see "tool_chinsert"
