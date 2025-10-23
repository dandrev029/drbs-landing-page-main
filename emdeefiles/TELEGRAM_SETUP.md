# Telegram Notifications Setup Guide

This guide will help you set up Telegram notifications for your DRBS landing page.

## What You'll Get

When someone submits a registration or support ticket, you'll receive an instant notification on Telegram with:

### Registration Notifications:
- 📋 Registration number
- 👤 Customer name
- 📧 Email and phone
- 📦 Selected plan
- 🏢 Installation location
- 📅 Preferred installation date
- 🎁 Referral code (if any)

### Ticket Notifications:
- 🎫 Ticket number
- 👤 Customer name and contact info
- 📂 Category and priority (with color indicators)
- 📝 Subject and description
- 📎 Number of attachments
- ⚠️ Special urgent alerts for HIGH PRIORITY tickets

## Setup Steps

### Step 1: Create a Telegram Bot

1. Open Telegram and search for **@BotFather**
2. Start a chat and send: `/newbot`
3. Follow the prompts:
   - Choose a name for your bot (e.g., "DRBS Notifications")
   - Choose a username (must end in 'bot', e.g., "drbs_notifications_bot")
4. **Save the Bot Token** - it looks like: `1234567890:ABCdefGHIjklMNOpqrsTUVwxyz`

### Step 2: Get Your Chat ID

**Option A: Using @userinfobot (Easiest)**
1. Search for **@userinfobot** in Telegram
2. Start a chat with it
3. It will send you your Chat ID (a number like `123456789`)

**Option B: Using your bot**
1. Start a chat with your new bot (search for the username you created)
2. Send any message to your bot (e.g., "Hello")
3. Visit this URL in your browser (replace YOUR_BOT_TOKEN):
   ```
   https://api.telegram.org/botYOUR_BOT_TOKEN/getUpdates
   ```
4. Look for `"chat":{"id":123456789}` in the response
5. That number is your Chat ID

**For Group Notifications:**
1. Create a Telegram group
2. Add your bot to the group
3. Make the bot an admin
4. Send a message in the group
5. Use the getUpdates URL method above
6. The Chat ID for groups starts with a minus sign (e.g., `-987654321`)

### Step 3: Configure Your .env File

Add these lines to your `.env` file:

```env
# Telegram Notifications
TELEGRAM_NOTIFICATIONS_ENABLED=true
TELEGRAM_BOT_TOKEN=your_bot_token_here
TELEGRAM_CHAT_ID=your_chat_id_here
```

**Example:**
```env
TELEGRAM_NOTIFICATIONS_ENABLED=true
TELEGRAM_BOT_TOKEN=1234567890:ABCdefGHIjklMNOpqrsTUVwxyz
TELEGRAM_CHAT_ID=123456789
```

**For group notifications:**
```env
TELEGRAM_CHAT_ID=-987654321
```

### Step 4: Update Docker Container

Since you're using Docker, you need to update the `.env` file inside the container:

```powershell
# Option 1: Restart the container (recommended)
docker-compose down
docker-compose up -d

# Option 2: Update manually
docker-compose exec app bash -c "echo 'TELEGRAM_NOTIFICATIONS_ENABLED=true' >> /var/www/html/.env"
docker-compose exec app bash -c "echo 'TELEGRAM_BOT_TOKEN=YOUR_TOKEN' >> /var/www/html/.env"
docker-compose exec app bash -c "echo 'TELEGRAM_CHAT_ID=YOUR_CHAT_ID' >> /var/www/html/.env"
```

### Step 5: Clear Cache

```powershell
docker-compose exec app php artisan config:clear
```

### Step 6: Test Your Setup

Run the test script:

```powershell
docker-compose exec app php /var/www/html/test-telegram.php
```

You should receive a test message on Telegram!

## Testing

### Test Registration Notification
Submit a test registration on your website and check Telegram.

### Test Ticket Notification
Submit a test support ticket and check Telegram.

## Troubleshooting

### Not receiving notifications?

1. **Check if enabled:**
   ```powershell
   docker-compose exec app grep "TELEGRAM" /var/www/html/.env
   ```

2. **Check logs:**
   ```powershell
   docker-compose exec app tail -f storage/logs/laravel.log
   ```

3. **Verify bot token:**
   - Visit: `https://api.telegram.org/botYOUR_TOKEN/getMe`
   - Should return bot information

4. **Verify chat ID:**
   - Send a message to your bot
   - Visit: `https://api.telegram.org/botYOUR_TOKEN/getUpdates`
   - Check the chat ID matches

5. **Check bot permissions:**
   - Make sure you've started a chat with the bot
   - For groups, ensure bot is admin

### Disable Notifications Temporarily

Set in `.env`:
```env
TELEGRAM_NOTIFICATIONS_ENABLED=false
```

Then clear cache:
```powershell
docker-compose exec app php artisan config:clear
```

## Message Format

### Registration Message Example:
```
🎉 NEW REGISTRATION

📋 Registration #: REG-68F8DBFDBF632
👤 Name: John Doe
📧 Email: john@example.com
📱 Phone: +1234567890
📦 Plan: 25MBPS
🏢 Location: Building A, Floor 5, Unit 501
📅 Preferred Date: Oct 25, 2025
⏰ Submitted: Oct 22, 2025 9:30 PM

✅ Status: Pending
```

### Ticket Message Example:
```
🔴 NEW SUPPORT TICKET

⚠️ HIGH PRIORITY - URGENT!

🎫 Ticket #: TKT-68F8E025A4789
👤 Name: Jane Smith
📧 Email: jane@example.com
📱 Phone: +9876543210
🔢 Account: ACC-12345
📂 Category: No Internet Connection
⚡ Priority: HIGH
📝 Subject: Internet not working
⏰ Submitted: Oct 22, 2025 9:45 PM

💬 Description:
My internet has been down for 2 hours...

📎 Attachments: 2 file(s)
```

## Features

✅ **Instant notifications** - Get notified immediately  
✅ **Rich formatting** - Easy to read with emojis and formatting  
✅ **Priority indicators** - Color-coded for tickets (🔴 High, 🟡 Medium, 🟢 Low)  
✅ **Complete information** - All relevant details in one message  
✅ **Error handling** - Won't break registration/ticket submission if Telegram fails  
✅ **Easy to disable** - Just set TELEGRAM_NOTIFICATIONS_ENABLED=false  

## Security Notes

- Keep your bot token secret
- Don't commit `.env` file to git
- Use environment variables for sensitive data
- Consider using a private group for notifications

## Support

If you need help:
1. Check the Laravel logs: `storage/logs/laravel.log`
2. Test the bot manually using the Telegram API
3. Verify all environment variables are set correctly
