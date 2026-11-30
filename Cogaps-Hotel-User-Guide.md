# Cogaps Hotel — Application User Guide

Welcome! This guide explains how to use the Cogaps Hotel website and admin area,
for both **guests** (people booking rooms) and **administrators** (hotel staff).

---

## Part 1 — For Guests

### 1. Browsing rooms
- Open **Rooms** to see everything available, or filter by collection
  (Standard, Deluxe, Executive, Suite, Presidential).
- Use the **Arrival / Departure** search on the homepage to check availability.
- Each room page shows photos, amenities, price per night, and live availability
  for the dates you pick.

### 2. Making a reservation (no account needed)
1. Pick **check-in** and **check-out** dates. The page immediately tells you
   whether the room is free, and shows the total price.
2. Enter your **name, email, and phone**. Your confirmation and receipt go to
   that email, so double-check it.
3. Optionally tell us **how you heard about us**.
4. Click **Reserve Now** — you will be taken to **Paystack** to pay securely
   by card, transfer, or USSD.
5. After payment you land on a **success page** with your booking reference
   (e.g. `BOOK-XXXXXXXXXXXX`). Keep it — quote it if you contact us.

> If your dates clash with another booking, the Reserve button disables
> itself and explains why. Unpaid reservations are released after 30 minutes.

### 3. Paying later / retrying payment
- If your payment fails, your booking is marked accordingly — simply start
  again or, if signed in, use **Retry Pay** from your dashboard.
- Never pay twice for the same reference: one successful payment confirms
  the booking, and duplicates are ignored automatically.

### 4. Creating an account (optional, but useful)
- **Register** with the same email you booked with, and all your previous
  bookings appear in your account automatically.
- From your **dashboard** you can view upcoming and past stays, retry payment
  on pending bookings, and cancel bookings you no longer need.

### 5. Contact & WhatsApp
- The **Contact** page and the WhatsApp button send messages straight to the
  hotel team, with your enquiry pre-filled per room.

---

## Part 2 — For Administrators

Sign in at `/login` with your admin account to reach the admin area.

### 1. Dashboard
The home screen shows at a glance:
- **Total bookings** (with confirmed/cancelled split), **Occupancy today**
  (rooms with a guest in-house, with a progress bar), **Revenue** from
  confirmed bookings, and **Pending / Expiring** payments with a shortcut.
- **Revenue — last 6 months** bar chart.
- **Upcoming check-ins** (next 7 days) and **Recent bookings**.

### 2. Analytics (Planning Insights)
A dedicated page for decisions on staffing, pricing, and marketing:

| Metric | What it means | How to use it |
|---|---|---|
| Avg Daily Rate (ADR) | Average price per sold night (30 days) | Falling ADR + full rooms = raise rates |
| RevPAR | Revenue per *available* room (sold or not) | The headline health number; grow it |
| This Month vs Last | Confirmed-revenue growth | Two negative months = act (promo/pricing) |
| Cancellation Rate | Share of decided bookings cancelled | Above 20% = consider part-payment or stricter terms |
| Lead time | Avg days between booking and arrival | Time promotions this far ahead |
| Repeat guests | Guests who booked more than once | Growing = loyalty works; reward returners |
| Occupancy Forecast | Confirmed rooms/day, next 14 days (red 80%+) | Staff red days; promote green days |
| Top Rooms (90d) | Highest-earning rooms + booking counts | Feature winners; review rooms that never appear |
| Demand Pace | When reservations were *made* (12 weeks) | Bookings up + revenue flat = over-discounting |
| Arrival Weekdays | Check-in days (90 days) | Roster housekeeping/front desk on peaks |
| Where Guests Come From | Bookings + revenue by source (Google, Instagram, agent…) | Spend marketing where revenue is tallest |

> Source tracking starts from the day it was enabled — history builds up
> from there. "How to read this page" on the Analytics screen repeats all
> of the above for whoever is on duty.

### 3. Bookings
- **Search** by reference, guest, or room; **filter** by status.
- Open a booking to see guest details (including "Heard via"), dates,
  payment info, and change its **status** (pending / confirmed / cancelled /
  completed).
- **Bulk actions:** tick rows → *Mark confirmed / completed / cancelled*.
  Cancelling asks for confirmation and frees the room. Handy for walk-in or
  cash payments (mark confirmed manually).

### 4. Rooms
- **Add / Edit**: name, collection, price, capacity, bedding, amenities
  (comma-separated), photos, status (Available / Maintenance / Booked).
- **Current Images**: tick any photo to remove it on save; use **Add More
  Images** to append. Removed images are deleted from storage too.
- The list shows a live red **Occupied** badge on rooms with a guest in-house
  today — no manual flipping needed.
- **Bulk actions:** mark several rooms Available / Maintenance / Booked at
  once (taking rooms offline stops new bookings immediately).
- Rooms with booking history cannot be deleted — set them Unavailable instead.

### 5. Collections, Services & Gallery
- **Collections** group rooms (e.g. Deluxe) with a photo and sort order.
  A collection with rooms in it cannot be deleted.
- **Services** are the hotel's offerings (spa, dining…) shown on the site.
- **Gallery** images appear in the public album. Replacing or deleting an
  item cleans up the old file automatically.
- Uploads accept JPG/PNG/GIF/WebP (SVG blocked for security), up to the
  stated size limits.

### 6. Messages, Settings & Activity Logs
- **Messages**: guest enquiries from the contact form. Opening one marks it
  read; the sidebar badge counts unread.
- **Settings**: hotel name, reservation email, phone, WhatsApp number and
  prefilled message, address, and description. Everything here flows into
  the website, the confirmation emails, and the WhatsApp buttons.
- **Activity Logs**: a tamper-evident trail of everything — sign-ins
  (admin vs guest logins are labelled and colour-tagged), bookings created /
  confirmed / cancelled / expired, payments, and every admin change (who did
  what, from which IP). Search, filter by event, and pick date ranges.
  Logs older than 6 months are pruned automatically.

---

## Good to know (both audiences)
- Payments are processed by **Paystack**; the hotel never sees card details.
- Confirmation emails come from the reservation address set in Settings.
- Prices are in **Naira (₦)**; check-in 2PM, check-out 12PM.
- If anything looks wrong with a booking, quote the **booking reference**
  when contacting support.
