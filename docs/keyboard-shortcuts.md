---
title: Keyboard Shortcuts
description: Keyboard controls for the Nepali date picker and the clock time picker.
---

# Keyboard Shortcuts

Both pickers can be used without a mouse. Focus the field (for example with <kbd>Tab</kbd>) and use the keys below.

## Date Picker

These work in `NepaliDatePicker` and `NepaliDatetimePicker`.

### Open, select and clear

| Key | Action |
| --- | ------ |
| <kbd>Enter</kbd> | Open the calendar. When it is open, select the focused day. |
| <kbd>Space</kbd> | Select the focused day. |
| <kbd>Esc</kbd> | Close the calendar. |
| <kbd>Backspace</kbd> / <kbd>Delete</kbd> / <kbd>Clear</kbd> | Clear the value. |

### Move between days

| Key | Action |
| --- | ------ |
| <kbd>←</kbd> | Previous day |
| <kbd>→</kbd> | Next day |
| <kbd>↑</kbd> | Same weekday, previous week |
| <kbd>↓</kbd> | Same weekday, next week |
| <kbd>Home</kbd> | Start of the week |
| <kbd>End</kbd> | End of the week |

### Move between months and years

| Key | Action |
| --- | ------ |
| <kbd>Page Up</kbd> or <kbd>Alt</kbd> + <kbd>←</kbd> | Previous month |
| <kbd>Page Down</kbd> or <kbd>Alt</kbd> + <kbd>→</kbd> | Next month |
| <kbd>Shift</kbd> + <kbd>Page Up</kbd> or <kbd>Alt</kbd> + <kbd>↑</kbd> | Previous year |
| <kbd>Shift</kbd> + <kbd>Page Down</kbd> or <kbd>Alt</kbd> + <kbd>↓</kbd> | Next year |

Disabled days, and days outside `minDate()` / `maxDate()`, are skipped. When [`disableNavWhenOutOfRange()`](date-time-picker.md#navigating-outside-the-range) is on (the default), the month and year keys stop at the limits.

## Clock Time Picker

These work in `ClockTimePicker`. The clock has a view for each unit: **hour → minute → second** (no second view when `seconds(false)` is used).

| Key | Action |
| --- | ------ |
| <kbd>Enter</kbd> | Open the clock. When it is open, confirm the current view and move to the next one, or select the time on the last view. |
| <kbd>←</kbd> | Previous enabled value in the current view (one `minutesStep()` in the minute view) |
| <kbd>→</kbd> | Next enabled value in the current view |
| <kbd>Alt</kbd> + <kbd>←</kbd> or <kbd>Page Up</kbd> | Previous view |
| <kbd>Alt</kbd> + <kbd>→</kbd> or <kbd>Page Down</kbd> | Next view |
| <kbd>Home</kbd> | First view (hour) |
| <kbd>End</kbd> | Last view (minute, or second when seconds are on) |
| <kbd>Esc</kbd> | Close the clock. |
| <kbd>Backspace</kbd> / <kbd>Delete</kbd> / <kbd>Clear</kbd> | Clear the value. |

Disabled times and times outside `minTime()` / `maxTime()` are skipped.

### Mouse and touch

| Action | Result |
| ------ | ------ |
| Click a number | Select it |
| Drag the clock hand | Change the value continuously |
| Double-click the clock face | Next view, or select the time on the last view |
| Click **hour**, **minute** or **second** in the header | Switch to that view |
| Click **AM** / **PM** | Switch between morning and afternoon |
