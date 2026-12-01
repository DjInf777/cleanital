#!/bin/bash

# Define the path to the email directory for a specific user
# Example: /home/username/mail/domain.com/emailaccount/new
email_dir="/path/to/mail/domain.com/emailuser/new"

# Find files (emails) in the "new" directory that have not been modified in the last 90 days
# This finds unread emails that are 90 days old or older
find "$email_dir" -type f -mtime +90
